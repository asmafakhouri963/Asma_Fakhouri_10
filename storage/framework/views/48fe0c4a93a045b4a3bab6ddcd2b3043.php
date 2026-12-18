<?php if(auth()->guard()->check()): ?>
    <a href="<?php echo e(route('notifications.index')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['active' => request()->routeIs('notifications.*')]); ?>">الإشعارات</a>
<?php endif; ?>
<?php /**PATH /home/claude/lamma/Modules/Notifications/Resources/views/partials/nav.blade.php ENDPATH**/ ?>