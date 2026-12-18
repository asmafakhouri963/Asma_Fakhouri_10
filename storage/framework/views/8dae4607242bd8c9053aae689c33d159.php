<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::layouts.app','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> <?php echo e($community->name); ?> <?php $__env->endSlot(); ?>

     <?php $__env->slot('actions', null, []); ?> 
        <?php if(auth()->guard()->check()): ?>
            <?php if (\Illuminate\Support\Facades\Blade::check('member', $community)): ?>
                <?php if (isset($component)) { $__componentOriginal441afb93b095f5103edce084289ee9f4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal441afb93b095f5103edce084289ee9f4 = $attributes; } ?>
<?php $component = Modules\Core\View\Components\StatusBadge::resolve(['status' => \Modules\Communities\Enums\MemberRole::Member] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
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
<?php endif; ?>
            <?php else: ?>
                <form method="POST" action="<?php echo e(route('communities.join', $community)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::button','data' => ['type' => 'submit']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'submit']); ?>انضم للمجتمع <?php echo $__env->renderComponent(); ?>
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
            <?php endif; ?>
        <?php else: ?>
            <?php if (isset($component)) { $__componentOriginald0f1fd2689e4bb7060122a5b91fe8561 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald0f1fd2689e4bb7060122a5b91fe8561 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::button','data' => ['href' => route('login')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('login'))]); ?>سجّل الدخول للانضمام <?php echo $__env->renderComponent(); ?>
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

        <?php if (\Illuminate\Support\Facades\Blade::check('organizer', $community)): ?>
            <?php if (isset($component)) { $__componentOriginal8e85b3457b662ef852eb5a7225f2d603 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8e85b3457b662ef852eb5a7225f2d603 = $attributes; } ?>
<?php $component = Modules\Core\View\Components\ExtensionSlot::resolve(['name' => 'community.organizer-actions','context' => ['communityId' => $community->id]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('extension-slot'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Modules\Core\View\Components\ExtensionSlot::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8e85b3457b662ef852eb5a7225f2d603)): ?>
<?php $attributes = $__attributesOriginal8e85b3457b662ef852eb5a7225f2d603; ?>
<?php unset($__attributesOriginal8e85b3457b662ef852eb5a7225f2d603); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e85b3457b662ef852eb5a7225f2d603)): ?>
<?php $component = $__componentOriginal8e85b3457b662ef852eb5a7225f2d603; ?>
<?php unset($__componentOriginal8e85b3457b662ef852eb5a7225f2d603); ?>
<?php endif; ?>
        <?php endif; ?>
     <?php $__env->endSlot(); ?>

     <?php $__env->slot('sidebar', null, []); ?> 
        <div class="card">
            <div class="muted">📍 <?php echo e($community->city); ?></div>
            <h3>الأعضاء (<?php echo e($community->members_count); ?>)</h3>
            <?php if (isset($component)) { $__componentOriginal92d1b6b7ef2327e4022d10b081640be2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal92d1b6b7ef2327e4022d10b081640be2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'communities::components.member-list','data' => ['members' => $community->members]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('communities::member-list'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['members' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($community->members)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal92d1b6b7ef2327e4022d10b081640be2)): ?>
<?php $attributes = $__attributesOriginal92d1b6b7ef2327e4022d10b081640be2; ?>
<?php unset($__attributesOriginal92d1b6b7ef2327e4022d10b081640be2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal92d1b6b7ef2327e4022d10b081640be2)): ?>
<?php $component = $__componentOriginal92d1b6b7ef2327e4022d10b081640be2; ?>
<?php unset($__componentOriginal92d1b6b7ef2327e4022d10b081640be2); ?>
<?php endif; ?>
        </div>
     <?php $__env->endSlot(); ?>

    <?php if($community->description): ?>
        <div class="card pre-line"><?php echo e($community->description); ?></div>
    <?php endif; ?>

    
    <?php if (isset($component)) { $__componentOriginal8e85b3457b662ef852eb5a7225f2d603 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8e85b3457b662ef852eb5a7225f2d603 = $attributes; } ?>
<?php $component = Modules\Core\View\Components\ExtensionSlot::resolve(['name' => 'community.show.main','context' => ['communityId' => $community->id]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('extension-slot'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Modules\Core\View\Components\ExtensionSlot::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8e85b3457b662ef852eb5a7225f2d603)): ?>
<?php $attributes = $__attributesOriginal8e85b3457b662ef852eb5a7225f2d603; ?>
<?php unset($__attributesOriginal8e85b3457b662ef852eb5a7225f2d603); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e85b3457b662ef852eb5a7225f2d603)): ?>
<?php $component = $__componentOriginal8e85b3457b662ef852eb5a7225f2d603; ?>
<?php unset($__componentOriginal8e85b3457b662ef852eb5a7225f2d603); ?>
<?php endif; ?>

    <?php if (isset($component)) { $__componentOriginald04b9949d0dada8faa8863322f9b06a8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald04b9949d0dada8faa8863322f9b06a8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => '405481c7ef61a4885c61c2bb7e69beb1::comments','data' => ['type' => 'community','id' => $community->id,'comments' => $community->comments]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('comments'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['type' => 'community','id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($community->id),'comments' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($community->comments)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald04b9949d0dada8faa8863322f9b06a8)): ?>
<?php $attributes = $__attributesOriginald04b9949d0dada8faa8863322f9b06a8; ?>
<?php unset($__attributesOriginald04b9949d0dada8faa8863322f9b06a8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald04b9949d0dada8faa8863322f9b06a8)): ?>
<?php $component = $__componentOriginald04b9949d0dada8faa8863322f9b06a8; ?>
<?php unset($__componentOriginald04b9949d0dada8faa8863322f9b06a8); ?>
<?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /home/claude/lamma/Modules/Communities/Resources/views/show.blade.php ENDPATH**/ ?>