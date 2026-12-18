
<div class="card">
    <h3>التسجيل</h3>

    <?php if($registration && $registration->status->isActive()): ?>
        <p>حالتك: <?php if (isset($component)) { $__componentOriginal441afb93b095f5103edce084289ee9f4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal441afb93b095f5103edce084289ee9f4 = $attributes; } ?>
<?php $component = Modules\Core\View\Components\StatusBadge::resolve(['status' => $registration->status] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Modules\Core\View\Components\StatusBadge::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal441afb93b095f5103edce084289ee9f4)): ?>
<?php $attributes = $__attributesOriginal441afb93b095f5103edce084289ee9f4; ?>
<?php unset($__attributesOriginal441afb93b095f5103edce084289ee9f4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal441afb93b095f5103edce084289ee9f4)): ?>
<?php $component = $__componentOriginal441afb93b095f5103edce084289ee9f4; ?>
<?php unset($__componentOriginal441afb93b095f5103edce084289ee9f4); ?>
<?php endif; ?></p>

        <?php if($registration->check_in_code): ?>
            <p>رمز الدخول: <code class="code"><?php echo e($registration->check_in_code); ?></code></p>
        <?php endif; ?>

        <?php if($waitlistRank): ?>
            <p class="muted">ترتيبك في قائمة الانتظار: <?php echo e($waitlistRank); ?></p>
        <?php endif; ?>

        <?php if($canCancel): ?>
            <?php if (isset($component)) { $__componentOriginal5ef37b8f54f924a0e00edd9e11ef4c49 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5ef37b8f54f924a0e00edd9e11ef4c49 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::confirm','data' => ['action' => route('registrations.destroy', $registration),'method' => 'DELETE','label' => 'إلغاء التسجيل']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('confirm'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('registrations.destroy', $registration)),'method' => 'DELETE','label' => 'إلغاء التسجيل']); ?>
                يمكنك الإلغاء حتى <?php echo e(\Modules\Core\Support\DateFormatter::format($cancelDeadline)); ?>. متأكد؟
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5ef37b8f54f924a0e00edd9e11ef4c49)): ?>
<?php $attributes = $__attributesOriginal5ef37b8f54f924a0e00edd9e11ef4c49; ?>
<?php unset($__attributesOriginal5ef37b8f54f924a0e00edd9e11ef4c49); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5ef37b8f54f924a0e00edd9e11ef4c49)): ?>
<?php $component = $__componentOriginal5ef37b8f54f924a0e00edd9e11ef4c49; ?>
<?php unset($__componentOriginal5ef37b8f54f924a0e00edd9e11ef4c49); ?>
<?php endif; ?>
        <?php else: ?>
            <p class="muted">انتهت مهلة الإلغاء (3 ساعات قبل البداية).</p>
        <?php endif; ?>
    <?php elseif($registration && $registration->status === \Modules\Registrations\Enums\RegistrationStatus::Attended): ?>
        <?php if (isset($component)) { $__componentOriginal5194778a3a7b899dcee5619d0610f5cf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::alert','data' => ['type' => 'success']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'success']); ?>سجّلت حضورك، شكراً لمشاركتك! <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $attributes = $__attributesOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__attributesOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf)): ?>
<?php $component = $__componentOriginal5194778a3a7b899dcee5619d0610f5cf; ?>
<?php unset($__componentOriginal5194778a3a7b899dcee5619d0610f5cf); ?>
<?php endif; ?>
    <?php elseif($event && $event->acceptsRegistrations): ?>
        <?php if(auth()->guard()->check()): ?>
            <form method="POST" action="<?php echo e(route('registrations.store', $event->id)); ?>">
                <?php echo csrf_field(); ?>
                <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::button','data' => ['type' => 'submit','class' => 'block']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit','class' => 'block']); ?>
                    <?php echo e($event->hasFreeSeat() ? 'سجّل حضورك' : 'انضم لقائمة الانتظار'); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
            </form>
        <?php else: ?>
            <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::button','data' => ['href' => route('login'),'class' => 'block']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('login')),'class' => 'block']); ?>سجّل الدخول للتسجيل <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $attributes = $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561)): ?>
<?php $component = $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561; ?>
<?php unset($__componentOriginald0f1fd2689e4bb7060122a5b91fe8561); ?>
<?php endif; ?>
        <?php endif; ?>
    <?php else: ?>
        <p class="muted">التسجيل مغلق لهذه الفعالية.</p>
    <?php endif; ?>

    <?php if($waitlistCount > 0): ?>
        <p class="muted">في قائمة الانتظار: <?php echo e($waitlistCount); ?></p>
    <?php endif; ?>
</div>
<?php /**PATH /home/claude/lamma/Modules/Registrations/Resources/views/partials/rsvp-panel.blade.php ENDPATH**/ ?>