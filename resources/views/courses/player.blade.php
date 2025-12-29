@extends('layouts.app')

@section('title', trans('pages.courses.player.title'))

@section('content')

   <div class="player-container">

      <aside class="player-sidebar"
             id="player-sidebar" 
             role="complementary">
         @include('courses.partials.sidebar')
      </aside>

      <div class="sidebar-overlay" 
           id="sidebar-overlay" 
           role="button" 
           tabindex="0">

      </div>

         <div class="player-main">

            <div class="display-flex flex-column flex-wrap background-surface-3 border-low p-3">

               <div class="display-flex align-center gap-2 mb-4">

                     <button class="aurora-button outline-button primary-button d-lg-none" 
                             id="mobile-sidebar-toggle" 
                             type="button"
                             aria-expanded="false" 
                             aria-controls="player-sidebar">

                        <span class="bi bi-list-nested" 
                              aria-hidden="true"> </span>

                     </button>

                     <button class="aurora-button outline-button primary-button d-none d-lg-block" 
                             id="desktop-sidebar-toggle"
                             type="button" 
                             aria-expanded="true" 
                             aria-controls="player-sidebar">

                        <span class="bi bi-layout-sidebar-inset" 
                              aria-hidden="true"> </span>

                     </button> 
                     
                     <p class="aurora-text-muted">
                        {{ trans('pages.courses.player.sidebar-label') }}
                     </p>

               </div>

               <h1 class="h3">
                  {{ $course->title }}
               </h1>

               <div class="display-flex flex-wrap justify-between align-center gap-3">

                     <p class="aurora-text-muted mb-0">
                        {{ $lesson->title }}
                     </p>

                     <form action="{{ localizedRoute('lessons.complete', $lesson) }}" 
                           method="POST">
                        @csrf

                        <div class="shadow-sm">

                           @if($isCompleted)
                              <button class="aurora-button success-button" 
                                      type="submit"
                                      title="{{ trans('pages.courses.player.mark-incomplete') }}">

                                 <span class="bi bi-check-lg" 
                                       aria-hidden="true"> </span>

                              </button>
                           @else
                              <button class="aurora-button outline-button success-button" 
                                      type="submit"
                                      title="{{ trans('pages.courses.player.mark-complete') }}">

                                 <span class="bi bi-check-lg" 
                                       aria-hidden="true"> </span>

                              </button>
                           @endif
                        </div>

                     </form>

               </div>

            </div>

            <article class="justify-center">

               @if($lesson->type === 'video' && 
                     !empty($videoUrl))

                     <div class="video-spacing">

                        <div class="video-container">

                           @if($lesson->video_source === 'upload')

                                 <video class="aurora-video" 
                                        controls 
                                        controlsList="nodownload" 
                                        preload="metadata"
                                        poster="{{ $lesson->thumbnail_url }}" 
                                        playsinline
                                        tabindex="0"
                                        aria-label="{{ trans('pages.courses.player.video-player', ['lesson' => $lesson->title]) }}">

                                    <source src="{{ $videoUrl }}" 
                                            type="video/mp4">

                                    <div class="aurora-alert alert-warning text-center mt-3"
                                         role="alert">
                                       <p>
                                          {{ trans('pages.courses.player.video-not-supported') }}
                                       </p>
                                    </div>

                                 </video>

                           @else

                                 <div class="video-responsive">

                                    <iframe class="aurora-frame" 
                                            src="{{ $videoUrl }}"
                                            title="{{ trans('pages.courses.player.video-title', ['lesson' => $lesson->title]) }}"
                                            allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                            allowfullscreen 
                                            loading="lazy">
                                    </iframe>

                                 </div>

                           @endif

                        </div>

                     </div>

               @elseif($lesson->type === 'text')

                  <div class="aurora-content">
                     <p>
                        {!! nl2br(e($lesson->content)) !!}
                     </p>
                  </div>

               @else

                  <div class="aurora-alert alert-warning text-center m-3" 
                       role="status">
                     <p>{{ trans('pages.courses.player.content-unavailable') }}</p>
                  </div>

               @endif

            </article>

            <nav class="display-flex flex-wrap justify-around align-center background-surface-3 border-high gap-3 py-5 p-3">

               @if($previousLesson)
                     <a class="aurora-button player-nav"
                        href="{{ localizedRoute('course.lessons', ['course' => $course, 'lesson' => $previousLesson]) }}"
                        rel="prev" 
                        title="{{ trans('pages.courses.player.previous') }}"
                        aria-label="{{ trans('pages.courses.player.previous-lesson', ['lesson' => $previousLesson->title]) }}">
                        <span class="bi bi-chevron-left me-1" 
                              aria-hidden="true"> </span>
                        {{ trans('pages.courses.player.previous') }}
                     </a>
               @else
                     <button class="aurora-button player-nav" 
                             disabled>

                        <span class="bi bi-chevron-left me-1" 
                              aria-hidden="true"> </span>

                     </button>
               @endif

               @if($nextLesson)
                     <a class="aurora-button player-nav"
                        href="{{ localizedRoute('course.lessons', ['course' => $course, 'lesson' => $nextLesson]) }}" 
                        rel="next"
                        title="{{ trans('pages.courses.player.next') }}"
                        aria-label="{{ trans('pages.courses.player.next-lesson', ['lesson' => $nextLesson->title]) }}">
                        {{ trans('pages.courses.player.next') }}
                        <span class="bi bi-chevron-right ms-1" 
                              aria-hidden="true"> </span>
                     </a>
               @else
                     <button class="aurora-button player-nav" 
                             disabled>

                        <span class="bi bi-chevron-right ms-1" 
                              aria-hidden="true"> </span>

                     </button>
               @endif

            </nav>

         </div>

   </div>

@endsection

@push('scripts')

<script>
   document.addEventListener('DOMContentLoaded', function() {

      const sidebar = document.getElementById('player-sidebar');
      const overlay = document.getElementById('sidebar-overlay');
      const mobileToggle = document.getElementById('mobile-sidebar-toggle');
      const desktopToggle = document.getElementById('desktop-sidebar-toggle');

      // Mobile Sidebar Toggle.

      if (mobileToggle) {
         mobileToggle.addEventListener('click', () => {
               const isOpen = sidebar.classList.toggle('is-open');
               overlay.classList.toggle('is-active');
               mobileToggle.setAttribute('aria-expanded', isOpen);
         });
      }

      // Desktop Sidebar Toggle.

      if (desktopToggle) {
         desktopToggle.addEventListener('click', () => {
               const isCollapsed = sidebar.classList.toggle('collapsed');
               desktopToggle.setAttribute('aria-expanded', !isCollapsed);
         });
      }

      // Close Sidebar on Overlay Click.

      if (overlay) {
         overlay.addEventListener('click', () => {
               sidebar.classList.remove('is-open');
               overlay.classList.remove('is-active');
               if (mobileToggle) {
                  mobileToggle.setAttribute('aria-expanded', false);
               }
         });
      }

      // Close Sidebar on Escape Key.

      document.addEventListener('keydown', (e) => {
         if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
               sidebar.classList.remove('is-open');
               overlay.classList.remove('is-active');
               if (mobileToggle) {
                  mobileToggle.setAttribute('aria-expanded', false);
                  mobileToggle.focus(); // Return focus to toggle button.
               }
         }
      });

   });
</script>

@endpush