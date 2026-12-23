<?php

namespace App\Http\Controllers\Admin;

use App\Admin\ContentTypes;
use App\Admin\Field;
use App\Http\Controllers\Controller;
use App\Support\Locales;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function index(string $type): View
    {
        $config = ContentTypes::all()[$type];
        $sort = $type === 'posts' ? ['published_at', 'desc'] : [$type === 'pages' ? 'id' : 'position', 'asc'];

        return view('admin.content.index', [
            'type' => $type,
            'config' => $config,
            'records' => $config['model']::query()->orderBy(...$sort)->orderBy('id')->paginate(50),
        ]);
    }

    public function create(string $type): View
    {
        $config = ContentTypes::all()[$type];

        return $this->form($type, new $config['model']);
    }

    public function edit(string $type, int $id): View
    {
        return $this->form($type, ContentTypes::all()[$type]['model']::query()->findOrFail($id));
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $config = ContentTypes::all()[$type];

        return $this->save($request, $type, new $config['model']);
    }

    public function update(Request $request, string $type, int $id): RedirectResponse
    {
        return $this->save($request, $type, ContentTypes::all()[$type]['model']::query()->findOrFail($id));
    }

    public function destroy(string $type, int $id): RedirectResponse
    {
        $config = ContentTypes::all()[$type];
        $record = $config['model']::query()->findOrFail($id);

        foreach ($config['fields'] as $field) {
            if ($field->type === 'image' && $record->{$field->name}) {
                Storage::disk('public')->delete($record->{$field->name});
            }
        }

        $record->delete();

        return redirect()->route('admin.content.index', $type)->with('status', __('admin.deleted'));
    }

    private function form(string $type, Model $record): View
    {
        return view('admin.content.form', [
            'type' => $type,
            'record' => $record,
            'fields' => ContentTypes::all()[$type]['fields'],
        ]);
    }

    private function save(Request $request, string $type, Model $record): RedirectResponse
    {
        $config = ContentTypes::all()[$type];
        $request->validate($this->rules($config['fields']), [], $this->names($config['fields']));

        foreach ($config['fields'] as $field) {
            if ($field->type === 'image') {
                $this->saveImage($request, $record, $field->name);
            } elseif ($field->type === 'toggle') {
                $record->{$field->name} = $request->boolean($field->name);
            } elseif ($field->translatable) {
                $record->{$field->name} = $this->translations($request, $field->name);
            } else {
                $record->{$field->name} = $request->input($field->name) ?? ($field->name === 'position' ? 0 : null);
            }
        }

        if ($config['slug_from']) {
            $record->slug = $this->slugs($record, $config['slug_from']);
        }

        $record->save();

        return redirect()->route('admin.content.edit', [$type, $record->getKey()])->with('status', __('admin.saved'));
    }

    /** @param list<Field> $fields */
    private function rules(array $fields): array
    {
        $rules = [];

        foreach ($fields as $field) {
            if (! $field->translatable) {
                $rules[$field->name] = $field->rules;

                continue;
            }

            foreach (Locales::codes() as $locale) {
                $rules["{$field->name}.{$locale}"] = $locale === Locales::default()
                    ? $field->rules
                    : array_map(fn (string $rule) => $rule === 'required' ? 'nullable' : $rule, $field->rules);
            }
        }

        return $rules;
    }

    /** @param list<Field> $fields */
    private function names(array $fields): array
    {
        $names = [];

        foreach ($fields as $field) {
            $names[$field->name] = __("admin.fields.{$field->name}");

            foreach (Locales::codes() as $locale) {
                $names["{$field->name}.{$locale}"] = __("admin.fields.{$field->name}").' ('.Locales::name($locale).')';
            }
        }

        return $names;
    }

    private function translations(Request $request, string $name): array
    {
        return collect(Locales::codes())
            ->mapWithKeys(fn (string $locale) => [$locale => $request->input("{$name}.{$locale}")])
            ->filter()
            ->all();
    }

    /** Fill empty slugs from the title and refuse one that another record already uses. */
    private function slugs(Model $record, string $source): array
    {
        $slugs = $record->slug ?? [];

        foreach (Locales::codes() as $locale) {
            $value = $record->{$source};
            $text = is_array($value) ? ($value[$locale] ?? null) : $value;

            if (empty($slugs[$locale]) && $text) {
                $slugs[$locale] = Str::slug($text, '-', $locale) ?: Str::lower(Str::random(8));
            }

            if (! empty($slugs[$locale]) && $record->newQuery()
                ->where("slug->{$locale}", $slugs[$locale])
                ->when($record->exists, fn ($query) => $query->whereKeyNot($record->getKey()))
                ->exists()) {
                throw ValidationException::withMessages(["slug.{$locale}" => __('admin.slug_taken')]);
            }
        }

        return $slugs;
    }

    private function saveImage(Request $request, Model $record, string $name): void
    {
        $old = $record->exists ? $record->{$name} : null;

        if ($file = $request->file($name)) {
            $record->{$name} = $file->store('uploads', 'public');
        } elseif ($request->boolean("remove_{$name}")) {
            $record->{$name} = null;
        } else {
            return;
        }

        if ($old) {
            Storage::disk('public')->delete($old);
        }
    }
}
