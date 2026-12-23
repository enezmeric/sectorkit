<?php

namespace App\Http\Controllers\Admin;

use App\Admin\ContentTypes;
use App\Http\Controllers\Admin\Concerns\HandlesFields;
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
    use HandlesFields;

    public function index(Request $request, string $type): View
    {
        $config = ContentTypes::all()[$type];
        $search = trim((string) $request->query('q'));
        $sort = $type === 'posts' ? ['published_at', 'desc'] : [$type === 'pages' ? 'id' : 'position', 'asc'];

        $query = $config['model']::query()->orderBy(...$sort)->orderBy('id');

        return view('admin.content.index', [
            'type' => $type,
            'config' => $config,
            'search' => $search,
            // Texts are stored as JSON with escaped letters, so compare them in PHP.
            'records' => $search === '' ? $query->paginate(50) : $query->get()->filter(
                fn (Model $record) => collect($record->{$config['title']})->contains(fn ($text) => mb_stripos((string) $text, $search) !== false)
            ),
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

    /** Show or hide a record straight from the list. */
    public function toggle(string $type, int $id): RedirectResponse
    {
        $record = ContentTypes::all()[$type]['model']::query()->findOrFail($id);
        abort_unless(array_key_exists('is_published', $record->getAttributes()), 404);
        $record->update(['is_published' => ! $record->is_published]);

        return back()->with('status', __($record->is_published ? 'admin.now_shown' : 'admin.now_hidden'));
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
        $this->validateFields($request, $config['fields'], 'admin.fields');

        foreach ($config['fields'] as $field) {
            $value = $this->fieldValue($request, $field, $record->{$field->name});
            $record->{$field->name} = $field->name === 'position' ? $value ?? 0 : $value;
        }

        if ($config['slug_from']) {
            $record->slug = $this->slugs($record, $config['slug_from']);
        }

        $record->save();

        return redirect()->route('admin.content.edit', [$type, $record->getKey()])->with('status', __('admin.saved'));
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
}
