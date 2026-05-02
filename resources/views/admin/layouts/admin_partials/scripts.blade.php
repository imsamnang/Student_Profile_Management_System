@php
    use App\Support\LocaleManager;
    $confirmDeleteMessages = [
        'title'   => __('admin.common.delete').'?',
        'text'    => __('admin.flash.deleted', ['resource' => __('admin.common.id')]),
        'confirm' => __('admin.common.delete'),
        'cancel'  => __('admin.common.cancel'),
    ];
@endphp

<script>
    window.spmsConfirmDeleteMessages = @json($confirmDeleteMessages);
    window.spmsLocale = @json(LocaleManager::current());
</script>

@php
    /** @var \Flasher\Prime\FlasherInterface|null $flasher */
    $flasher = app('flasher');
@endphp

@if($flasher)
    {!! $flasher->render() !!}
@endif

@stack('scripts')
