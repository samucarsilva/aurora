<?php

return [

    'admin' => [

        'aurora' => [

            'edit' => [
                'title' => ':site_name Management',
                'general-settings' => 'General Settings',
                'platform-name' => 'Platform Name',
                'platform-name-help' => 'This name will appear in the browser tab and elsewhere on the site.',
                'platform-logo' => 'Platform Logo',
                'platform-logo-help' => 'Recommended: .PNG or .SVG with transparent background, Max. 2MB.',
                'logo-preview' => 'Logo Preview',
            ],

        ],

        'courses' => [

            'index' => [

                'title' => 'Course Management',

                'table' => [
                    'id' => 'ID',
                    'thumbnail' => 'Thumbnail',
                    'title' => 'Title',
                    'lessons' => 'Lessons',
                    'status' => 'Status',
                    'actions' => 'Actions',
                    'published' => 'Published',
                    'unpublished' => 'Unpublished',
                    'delete-confirm' => 'Are you sure you want to delete this course and all its lessons? This action is irreversible.',
                    'no-courses-search' => 'No Courses Found For The Search: ":search".',
                    'no-courses-yet' => 'No Courses Added Yet.',
                ],

            ],

            'create' => [
                'title' => 'Add Course',
            ],

            'edit' => [
                'title' => 'Edit Course',
            ],

            'show' => [
                'title' => 'View Course',
                'subtitle' => 'Manage the details and classes for this course.',
                'course-lessons' => 'Course Lessons',
                'no-lessons' => 'No lessons added to this course yet.',
                'drag-drop-info' => 'Drag and drop lessons to reorder them.',
                'delete-lesson-confirm' => 'Are you sure you want to delete this lesson?',
                'total-lessons' => 'Total Lessons',
            ],

            'partials' => [

                'form' => [
                    'title' => 'Course Title',
                    'slug' => 'Identifier',
                    'slug-help' => 'Defines the course address in the URL.',
                    'slug-warning' => 'This course has enrolled students. Changing the slug will break existing links.',
                    'description' => 'Description',
                    'published' => 'Published',
                    'label-yes' => 'Yes',
                    'published-help' => 'If checked, the course will be visible to students.',
                    'label-thumbnail' => 'Thumbnail',
                    'thumbnail-preview' => 'Thumbnail Preview',
                ],

            ],

        ],

        'lessons' => [

            'create' => [
                'title' => 'Add Lesson',
            ],

            'edit' => [
                'title' => 'Edit Lesson',
            ],

            'partials' => [

                'form' => [
                    'title' => 'Title',
                    'type' => 'Type',
                    'text' => 'Text',
                    'video' => 'Video',
                    'text-content' => 'Text Content',
                    'label-thumbnail' => 'Thumbnail',
                    'thumbnail-preview' => 'Thumbnail Preview',
                    'origin' => 'Origin',
                    'file' => 'File',
                    'url' => 'URL',
                    'video-file' => 'Video File',
                    'replace-video' => 'Replace Video',
                    'current-video' => 'Current Video',
                    'video-url' => 'Video URL',
                ],

            ],

        ],

        'users' => [

            'index' => [
                'title' => 'User Management',
                'filter-role' => 'Filter by Role',
                'all-users' => 'All Users',
                'admin' => 'Admin',
                'student' => 'Student',
                'picture' => 'Picture',
                'name' => 'Name',
                'username' => 'Username',
                'email' => 'E-Mail',
                'role' => 'Role',
                'registration-date' => 'Registration Date',
                'actions' => 'Actions',
                'you' => 'You',
                'no-permission' => 'No Permission',
                'no-users-found' => 'No users found with filters applied.',
            ],

        ],

        'dashboard' => [
            'title' => 'Admin Dashboard',
        ],

    ],

    'about' => [

        'title' => 'About',
        
        'hero-heading' => 'Aurora Platform',
        'hero-description' => 'An open-source Learning Management System — LMS — developed as a technical course project, now available for anyone to use and learn from.',
        
        'origin' => [
            'title' => 'Born from Learning',
            'description' => 'Aurora Platform started as a technical course project focused on web development with Laravel. What began as an academic exercise evolved into a fully functional LMS that demonstrates clean architecture and modern development practices. While originally educational in nature, the platform is production-ready and can serve as a foundation for corporate training or educational initiatives.',
        ],
        
        'technical' => [
            'title' => 'Built for Simplicity',
            'description' => 'Developed with modern technologies, Aurora emphasizes maintainable code over complexity. Every component is designed to be understood and modified, making it an excellent resource for learning or customization.',
        ],
        
        'team' => [
            'title' => 'Meet the Team',
            'subtitle' => 'The Developers Behind Aurora Platform.',
        ],
        
        'getting-started' => [
            'title' => 'Getting Started',
            'description' => 'Ready to explore the code or deploy your own instance? Our documentation covers everything from installation to contribution guidelines.',
        ],
    ],

    'certificate' => [

        'verify' => [
            'title' => 'Verify Certificate',
            'heading' => 'Verify Authenticity',
            'description' => 'Enter the certificate\'s unique code to validate its authenticity.',
            'code-label' => 'Certificate Code',
            'code-placeholder' => 'Enter certificate code',
            'button' => 'Verify',
            'valid-certificate' => 'Valid Certificate!',
            'issued-to' => 'This certificate was issued to:',
            'for-completion' => 'For completion of the course:',
            'issued-on' => 'Issued on',
            'invalid-certificate' => 'Invalid Certificate',
            'required-field' => 'Required Field',
        ],

    ],

    'courses' => [

        'index' => [
            'title' => 'Courses',
            'heading' => 'Courses',
        ],

        'show' => [
            'title' => 'Course Details',
            'learning' => 'What You Will Learn',
            'no-description' => 'No description has been added to this course.',
            'curriculum' => 'This course does not have a curriculum yet.',
            'continue-learning-label' => 'Continue learning :course',
            'no-classes-yet' => 'This course does not have classes yet.',
            'unenroll' => 'Unenroll',
            'unenroll-confirm' => 'Are you sure you want to unenroll from this course? All your progress will be lost.',
            'unenroll-label' => 'Unenroll from :course',
            'enroll' => 'Enroll Now',
            'enroll-label' => 'Enroll in :course',
            'classes' => 'Classes',
        ],

        'player' => [
            'title' => 'Course Player',
            'sidebar-label' => 'Course Lessons',
            'mark-incomplete' => 'Mark As Incomplete',
            'mark-complete' => 'Mark As Complete',
            'video-player' => 'Video player for :lesson',
            'video-not-supported' => 'Your browser does not support the video tag.',
            'video-title' => 'Video: :lesson',
            'content-unavailable' => 'Content Unavailable.',
            'previous-lesson' => 'Previous Lesson: :lesson',
            'next-lesson' => 'Next Lesson: :lesson',
            'previous' => 'Previous',
            'next' => 'Next',
        ],

        'partials' => [

            'card' => [
                'classes' => 'Classes',
                'details' => 'Details',
                'no-courses-found' => 'No Courses Found',
                'no-results-for' => 'No results found for the search:',
                'try-adjusting' => 'Try adjusting your search filters or',
                'no-description' => 'No description has been added to this course.',
                'clear-search' => 'clear the search',
                'to-see-all' => 'to see all courses.',
                'no-courses-available' => 'No Courses Available',
                'check-back-soon' => 'No courses have been published yet. Check back soon!',
            ],

            'sidebar' => [
                'back-to-dashboard' => 'Back to dashboard',
                'progress-section' => 'Course progress',
                'progress' => 'Progress',
                'progress-percentage' => 'Progress: :percentage percent',
                'course-progress' => ':course progress: :percentage percent',
                'lessons-list' => 'Course lessons',
                'course-lessons' => 'Lessons',
                'lesson-link' => ':lesson - :status - :type',
                'completed' => 'Completed',
                'not-completed' => 'Not completed',
                'current' => 'Current lesson',
                'not-started' => 'Not started',
                'video' => 'Video',
                'text' => 'Text',
            ],

        ],

    ],

    'dashboard' => [
        'title' => 'Your Dashboard',
        'profile-picture-alt' => 'Profile Picture of :name',
        'edit-profile-title' => 'Edit Profile',
        'admin-panel-title' => 'Access Admin Panel',
        'my-courses-title' => 'My Courses',
        'no-enrollments' => 'You are not yet enrolled in any course.',
        'completed-on' => 'Completed on',
        'progress-percentage' => ':percentage% Completed',
        'progress-label' => 'Progress in :course: :percentage%',
        'continue-course' => 'Continue :course',
        'no-lessons-available' => 'This course has no lessons available yet.',
        'download-certificate' => 'Download certificate for :course',
    ],

    'forgot' => [
        'title' => 'Forgot Password',
        'heading' => 'Forgot Password',
        'description' => 'No problem. Enter your email address and we\'ll send you a link to create a new password.',
        'email' => 'E-Mail',
        'button' => 'Submit',
        'login' => 'Sign In',
    ],

    'home' => [

        'title' => 'Home',

        'guest' => [

            'hero-heading' => 'Welcome to :site_name',
            'hero-description' => 'A free and open-source course platform. Start your learning journey today!',
            'create-account' => 'Create Account',
            
            'for-businesses-title' => 'For Businesses',
            'for-businesses-description' => 'Train your team with a self-hosted platform. Custom courses, no subscriptions, full control.',

            'for-developers-title' => 'For Developers',
            'for-developers-description' => 'Complete and documented Laravel codebase. Open-source, customizable, ready to be adapted to your needs.',
            
            'featured-courses-title' => 'Featured Courses',
            'no-courses-heading' => 'No courses have been published yet.',
            'no-courses-description' => 'Welcome to your course platform! Log in as an administrator to start creating and publishing your courses.',

        ],

        'user' => [

            'greeting' => 'Hello, Student!',
            'continue-watching-prompt' => 'Pick up where you left off!',
            'continue-watching-title' => 'Keep Learning: :course',
            'continue-watching-description' => 'Return to class and continue your learning journey.',

            'not-enrolled' => 'You are not enrolled in any course: explore the available courses and start your learning.',
            
            'my-courses-title' => 'My Courses',
            'not-enrolled-any' => 'You are not yet enrolled in any course.',
            'progress-label' => 'Progress',
            'no-lessons-available' => 'This course has no lessons available yet.',
            
            'discover-title' => 'Discover New Courses',
            'all-enrolled' => 'You are enrolled in all available courses.',
            'no-published-courses' => 'No courses have been published yet. Check back soon!',
        ],

    ],

    'login' => [
        'title' => 'Login',
        'heading' => 'Sign In',
        'email' => 'E-Mail',
        'password' => 'Password',
        'forgot' => 'Forgot Password',
        'button' => 'Login',
        'register' => 'Sign Up',
    ],

    'profile' => [
        'title' => 'Edit Profile',
        'back-to-dashboard' => 'Back to Dashboard',
        'profile-picture-alt' => 'Profile picture of :name',
        'profile-section' => 'Profile',
        'name' => 'Name',
        'username' => 'Username',
        'email' => 'E-Mail',
        'picture' => 'Profile Picture',
        'picture-preview-alt' => 'Picture preview',
        'picture-help' => 'Accepted formats: JPG, PNG, WebP. Max 2MB.',
        'password-section' => 'Password',
        'current-password' => 'Current Password',
        'new-password' => 'New Password',
        'confirm-password' => 'Confirm Password',
        'password-requirements' => 'Minimum 8 characters.',
        'account-section' => 'Account',
        'danger-zone' => 'Danger Zone',
        'delete-warning' => 'Once your account is deleted, all your features and data will be permanently removed.',
        'delete-confirm-title' => 'Are you sure?',
        'delete-confirm-text' => 'This action cannot be undone. Enter your password to confirm.',
        'password' => 'Password',
    ],

    'register' => [
        'title' => 'Register',
        'heading' => 'Sign Up',
        'name' => 'Name',
        'email' => 'E-Mail',
        'password' => 'Password',
        'confirm' => 'Confirm Password',
        'button' => 'Register',
        'login' => 'Sign In',
    ],

    'reset' => [
        'title' => 'Reset Password',
        'heading' => 'Reset Password',
        'email' => 'E-Mail',
        'password' => 'New Password',
        'confirm' => 'Confirm Password',
        'button' => 'Reset Password',
    ],

];