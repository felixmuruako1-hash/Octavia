<x-layouts.app :title="$course->title">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
        <div class="lg:col-span-8 space-y-gutter">
            <header class="space-y-3">
                @if ($course->category)
                    <span class="text-label-caps font-label-caps text-primary uppercase tracking-wider">{{ $course->category->name }}</span>
                @endif
                <h1 class="text-headline-lg-mobile md:text-headline-xl font-headline-xl text-on-background">{{ $course->title }}</h1>
                <p class="text-body-md text-on-surface-variant">{{ $course->description }}</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($course->tags as $tag)
                        <span class="inline-flex items-center px-2 py-1 bg-primary-container/10 border border-primary/20 rounded text-code-md font-code-md text-primary">{{ $tag->name }}</span>
                    @endforeach
                </div>
            </header>

            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
                <h2 class="text-headline-lg-mobile font-headline-lg-mobile text-on-background">Course content</h2>
                @foreach ($course->modules as $module)
                    <div class="border border-outline-variant/50 rounded-lg overflow-hidden">
                        <div class="bg-surface-container-high px-4 py-3 font-bold text-on-background">{{ $module->title }}</div>
                        <ul class="divide-y divide-outline-variant/30">
                            @foreach ($module->lessons as $lesson)
                                <li class="flex items-center justify-between px-4 py-3">
                                    <span class="flex items-center gap-3 text-body-sm text-on-background">
                                        <span class="material-symbols-outlined text-on-surface-variant text-[18px]">{{ $lesson->type->icon() }}</span>
                                        {{ $lesson->title }}
                                    </span>
                                    @if ($isEnrolled || $lesson->is_preview)
                                        <a href="{{ route('lessons.show', $lesson) }}" class="text-label-caps font-label-caps text-primary uppercase hover:underline">{{ $lesson->is_preview && ! $isEnrolled ? 'Preview' : 'Open' }}</a>
                                    @else
                                        <span class="material-symbols-outlined text-on-surface-variant text-[18px]">lock</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-4 space-y-gutter">
            <div class="bg-surface-container border border-outline-variant rounded-xl p-6 space-y-4">
                @if ($isEnrolled && $progress)
                    <div class="space-y-2">
                        <div class="flex justify-between text-body-sm text-on-surface-variant">
                            <span>Progress</span>
                            <span>{{ $progress->progress_percentage }}%</span>
                        </div>
                        <div class="w-full bg-surface-container-highest rounded-full h-2 overflow-hidden border border-outline-variant/50">
                            <div class="bg-primary h-full rounded-full" style="width: {{ $progress->progress_percentage }}%"></div>
                        </div>
                    </div>
                    @if ($progress->lastLesson)
                        <a href="{{ route('lessons.show', $progress->lastLesson) }}" class="w-full block text-center px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Resume</a>
                    @endif
                @else
                    @if ($subscriptionCoversCourse)
                        <span class="inline-flex items-center gap-1 text-label-caps font-label-caps text-primary uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[16px]">verified</span> Included in your subscription
                        </span>
                    @else
                        <p class="text-headline-lg font-headline-lg text-on-background">{{ $course->formattedPrice() }}</p>
                    @endif
                    @auth
                        @if ($recentPayment?->status->value === 'pending')
                            <p class="text-body-sm text-on-surface-variant bg-surface-variant/50 border border-outline-variant rounded-lg px-4 py-3">
                                We're confirming your last payment with Paystack — this usually takes a few seconds after checkout completes. Refresh this page in a moment, or try again below.
                            </p>
                        @elseif ($recentPayment?->status->value === 'failed')
                            <p class="text-body-sm text-error bg-error/10 border border-error/30 rounded-lg px-4 py-3">
                                Your last payment attempt didn't go through. Try again below.
                            </p>
                        @endif
                        @if ($hasIncompletePrerequisite)
                            <p class="text-body-sm text-on-surface-variant bg-surface-variant/50 border border-outline-variant rounded-lg px-4 py-3">
                                Complete the prerequisite course(s) below first — this one isn't available to enroll in or purchase yet.
                            </p>
                        @elseif ($course->is_free || $subscriptionCoversCourse)
                            <form method="POST" action="{{ route('courses.enroll', $course->slug) }}">
                                @csrf
                                <x-primary-button>{{ $subscriptionCoversCourse ? 'Start course' : 'Enroll now' }}</x-primary-button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('payments.purchase', $course->slug) }}">
                                @csrf
                                <x-primary-button>Purchase course</x-primary-button>
                            </form>
                            @if (! $course->excluded_from_subscription)
                                <a href="{{ route('subscriptions.index') }}" class="block text-center text-body-sm text-primary hover:underline">or subscribe for access to this and every other course</a>
                            @endif
                        @endif
                        @error('enrollment')
                            <p class="text-body-sm text-error">{{ $message }}</p>
                        @enderror
                        @error('purchase')
                            <p class="text-body-sm text-error">{{ $message }}</p>
                        @enderror
                    @else
                        <a href="{{ route('login') }}" class="w-full block text-center px-6 py-3 bg-primary text-on-primary rounded font-label-caps text-label-caps uppercase hover:bg-primary-fixed transition-colors">Sign in to enroll</a>
                    @endauth
                @endif

                <div class="pt-4 border-t border-outline-variant space-y-2 text-body-sm text-on-surface-variant">
                    <div class="flex justify-between"><span>Level</span><span class="text-on-background">{{ $course->level->label() }}</span></div>
                    <div class="flex justify-between"><span>Estimated time</span><span class="text-on-background">{{ $course->estimated_minutes }} min</span></div>
                    @if ($course->reviews->isNotEmpty())
                        <div class="flex justify-between"><span>Rating</span><span class="text-on-background">{{ $course->averageRating() }} / 5</span></div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
