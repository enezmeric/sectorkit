@props(['name'])
@php
    $paths = [
        'today' => 'M4 11 12 4l8 7v9h-5v-6H9v6H4z',
        'calendar' => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4',
        'quote' => 'M4 12V4h8l8 8-8 8zM8.500 8.500v.100',
        'questions' => 'M9 6h11M9 12h11M9 18h11M4 6l1 1 1.500-2M4 12l1 1 1.500-2M4 18l1 1 1.500-2',
        'message' => 'M4 5h16v12H9l-5 4z',
        'services' => 'M4 6h16M4 12h16M4 18h10',
        'team' => 'M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM2.5 20c.5-4 3-6 6.500-6s6 2 6.500 6M16 4.500a3.500 3.500 0 0 1 0 6.500M18 14.500c2 .8 3.200 2.700 3.500 5.500',
        'posts' => 'M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h5',
        'faqs' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM9.500 9.500a2.500 2.500 0 1 1 3.500 2.300c-.7.300-1 .8-1 1.700M12 16.800v.200',
        'pages' => 'M5 4h14v16H5zM8 8h8M8 12h8M8 16h5',
        'clock' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 7v5l3.500 2',
        'settings' => 'M4 7h9M17 7h3M4 17h3M11 17h9M15 9a2 2 0 1 0 0-4 2 2 0 0 0 0 4zM9 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4z',
        'users' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4.500 21c.5-4.500 3.300-6.500 7.500-6.500s7 2 7.500 6.500',
        'account' => 'M7 11V8a5 5 0 0 1 10 0v3M5 11h14v10H5z',
        'site' => 'M14 4h6v6M20 4l-9 9M18 14v6H4V6h6',
        'exit' => 'M10 4H4v16h6M9 12h11M16 8l4 4-4 4',
        'search' => 'M10.500 17a6.500 6.500 0 1 0 0-13 6.500 6.500 0 0 0 0 13zM15.500 15.500 21 21',
        'check' => 'm5 12.500 4.500 4.500L19 7.500',
    ];
@endphp
<svg class="icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $paths[$name] }}"/></svg>
