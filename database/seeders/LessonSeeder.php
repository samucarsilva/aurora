<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;

use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */

    public function run(): void
    {

        $placeholderVideoUrl = 'videos/aurora/default-course.mp4';

        // Creating example lessons to seed the database.

        $lessonsBySlug = [

            // Front-End Developer

            'front-end-developer' => [

                [
                    'title' => 'Introduction to Front-End Development',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Setting Up Your Development Environment',
                    'content' => 'Before you start coding, you need to set up a proper development environment. This includes choosing and installing a code editor, setting up a local server, and installing essential tools.

                    A good code editor is crucial for productivity. Popular choices include Visual Studio Code, Sublime Text, and Atom. VS Code is particularly recommended for beginners due to its extensive plugin ecosystem and built-in features.

                    You will also need a modern web browser with developer tools. Chrome DevTools and Firefox Developer Edition are excellent choices. These tools allow you to inspect HTML elements, debug CSS, monitor network requests, and test responsive designs.

                    Finally, install Node.js and npm (Node Package Manager) even if you are focusing on front-end development. Many modern front-end tools and frameworks rely on these technologies for build processes and package management.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'HTML Fundamentals: Structure and Semantics',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'HTML Forms and Input Elements',
                    'content' => 'HTML forms are essential for collecting user input on web pages. Forms consist of various input elements like text fields, checkboxes, radio buttons, and submit buttons, all wrapped within a <form> element.

                    The <form> element defines where the form starts and ends, and includes attributes like action (where to send data) and method (how to send data - GET or POST). Inside forms, you will use elements like <input>, <textarea>, <select>, and <button>.

                    Input elements have different types: text, email, password, number, date, checkbox, radio, and more. Each type provides specific validation and user interface behavior. For example, email inputs automatically validate email format, while date inputs provide date pickers.

                    Proper form structure includes labels for accessibility, fieldsets for grouping related inputs, and appropriate input types for better user experience and built-in validation.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'CSS Basics: Selectors and Properties',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'CSS Box Model and Layout Fundamentals',
                    'content' => 'The CSS Box Model is a fundamental concept that describes how elements are structured and spaced on a web page. Every HTML element is essentially a rectangular box consisting of four areas: content, padding, border, and margin.

                    Content is the actual text, images, or other media inside the element. Padding is the space between the content and the border, creating internal spacing. The border surrounds the padding and content, and can be styled with different colors, widths, and styles. Margin is the outermost layer, creating space between the element and surrounding elements.

                    Understanding the box model is crucial for controlling layout and spacing. By default, an element\'s width and height only apply to the content area, but you can change this behavior using the box-sizing property. Setting box-sizing to border-box makes width and height include padding and border, which often makes calculations easier.

                    The box model directly impacts how elements flow in the document and how they interact with each other spatially.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Flexbox: Modern CSS Layout',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'CSS Grid: Two-Dimensional Layouts',
                    'content' => 'CSS Grid Layout is a powerful system for creating two-dimensional layouts on the web. Unlike Flexbox, which is primarily one-dimensional, Grid allows you to work with both rows and columns simultaneously, making it ideal for complex page layouts.

                    Grid introduces concepts like grid container (the parent element), grid items (direct children), grid lines (the dividing lines), grid tracks (rows or columns), and grid areas (rectangular areas bounded by four grid lines).

                    To create a grid, you apply display: grid to a container and define the structure using grid-template-columns and grid-template-rows. You can use various units like pixels, percentages, fr (fraction units), and functions like repeat() and minmax().

                    Grid placement can be automatic or explicit. You can position items using line numbers, named lines, or area names. This flexibility makes Grid perfect for both simple layouts and complex, responsive designs that would be difficult to achieve with other CSS layout methods.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Responsive Web Design Principles',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'JavaScript Fundamentals: Variables and Data Types',
                    'content' => 'JavaScript is a dynamic programming language that powers interactivity on the web. Understanding variables and data types is essential for writing effective JavaScript code.

                    Variables in JavaScript can be declared using var, let, or const. The let keyword creates block-scoped variables that can be reassigned, while const creates block-scoped variables that cannot be reassigned. The older var keyword creates function-scoped variables and should generally be avoided in modern JavaScript.

                    JavaScript has several primitive data types: number (for integers and floating-point numbers), string (for text), boolean (true or false), undefined (declared but not assigned), null (intentional absence of value), and symbol (unique identifiers). There is also the object data type for complex data structures.

                    JavaScript is dynamically typed, meaning variable types are determined at runtime and can change. This flexibility is powerful but requires careful attention to data types to avoid unexpected behavior in your programs.',
                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'DOM Manipulation and Event Handling',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Asynchronous JavaScript: Promises and Fetch API',
                    'content' => 'Asynchronous programming is crucial in JavaScript for handling operations that take time, such as API calls, file operations, or timers. Modern JavaScript provides several tools for managing asynchronous code, with Promises being the foundation.

                    A Promise represents the eventual completion or failure of an asynchronous operation. Promises have three states: pending (initial state), fulfilled (operation completed successfully), or rejected (operation failed). You can handle these states using .then() for success and .catch() for errors.

                    The Fetch API is a modern way to make HTTP requests in JavaScript, replacing the older XMLHttpRequest. Fetch returns a Promise that resolves to a Response object. You can then extract data using methods like .json(), .text(), or .blob().

                    Async/await syntax provides a more readable way to work with Promises, allowing you to write asynchronous code that looks and feels more like synchronous code. This makes complex asynchronous operations much easier to understand and debug.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Introduction to React.js',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'React Components and JSX',
                    'content' => 'React components are the building blocks of React applications. They are reusable pieces of UI that can manage their own state and lifecycle. Components can be written as functions (functional components) or classes (class components), with functional components being preferred in modern React development.

                    JSX (JavaScript XML) is a syntax extension for JavaScript that allows you to write HTML-like code within JavaScript. JSX makes it easier to write and visualize the structure of your React components. Under the hood, JSX is transformed into regular JavaScript function calls.

                    Components receive data through props (properties), which are read-only parameters passed from parent to child components. This creates a unidirectional data flow that makes applications predictable and easier to debug.

                    State management within components allows them to maintain and update their own data. Functional components use hooks like useState to manage state, while class components use this.state and this.setState. Understanding component composition and the component lifecycle is essential for building complex React applications.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Building Your First React Project',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

            ],

            // Back-End Developer

            'back-end-developer' => [

                [
                    'title' => 'Introduction to Back-End Development',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Server-Side Programming Fundamentals',
                    'content' => 'Back-end development focuses on server-side logic, databases, and the infrastructure that powers web applications. While front-end development deals with what users see and interact with, back-end development handles data processing, business logic, authentication, and communication with databases and external services.

                    The back-end consists of three main components: the server (hardware or cloud infrastructure that hosts your application), the application (your server-side code that processes requests and implements business logic), and the database (where your application\'s data is stored and retrieved).

                    Server-side programming languages like PHP, Python, Java, JavaScript (Node.js), Ruby, and C# provide different approaches to building back-end systems. Each language has its strengths: PHP excels in web development with frameworks like Laravel, Python offers simplicity and extensive libraries, while Node.js allows JavaScript developers to use the same language on both front-end and back-end.

                    Understanding the request-response cycle is fundamental to back-end development. When a user interacts with a web application, their browser sends HTTP requests to your server. Your back-end code processes these requests, possibly interacting with databases or external APIs, then returns appropriate HTTP responses containing the requested data or confirming actions.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'HTTP Protocol and RESTful APIs',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Database Design and Relational Databases',
                    'content' => 'Databases are the foundation of most web applications, providing persistent storage for application data. Understanding database design principles is crucial for building scalable and maintainable applications.

                    Relational databases organize data into tables with rows and columns, where relationships between different pieces of data are established through foreign keys. Proper database design follows normalization principles to reduce data redundancy and improve data integrity. The most common normal forms are 1NF (atomic values), 2NF (no partial dependencies), and 3NF (no transitive dependencies).

                    Entity-Relationship (ER) modeling helps visualize database structure before implementation. Entities represent objects or concepts in your application (users, products, orders), attributes define properties of entities, and relationships show how entities connect to each other.

                    Indexing is crucial for database performance. Indexes speed up data retrieval but slow down data modification operations. Understanding when and how to create indexes, especially on frequently queried columns and foreign keys, significantly impacts application performance as data volume grows.

                    Database constraints (primary keys, foreign keys, unique constraints, check constraints) maintain data integrity by preventing invalid data from being inserted. These constraints should be designed into the database schema rather than relying solely on application-level validation.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'SQL Fundamentals: Queries and Data Manipulation',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'PHP Basics: Syntax, Variables, and Functions',
                    'content' => 'PHP is a server-side scripting language specifically designed for web development. PHP code runs on the server and generates HTML, CSS, or other content that is sent to the client\'s browser. Understanding PHP syntax and fundamental concepts is essential for building dynamic web applications.

                    PHP variables are prefixed with the $ symbol and are dynamically typed, meaning you don\'t need to declare variable types explicitly. PHP supports various data types including strings, integers, floats, booleans, arrays, and objects. Variable scope determines where variables can be accessed - global variables are available throughout the script, while local variables are only accessible within the function where they are defined.

                    Functions in PHP allow you to organize code into reusable blocks. PHP includes hundreds of built-in functions for tasks like string manipulation, array operations, file handling, and database interactions. You can also create custom functions to encapsulate specific logic for your application.

                    PHP\'s integration with HTML makes it particularly suitable for web development. You can embed PHP code directly within HTML using opening and closing PHP tags, allowing dynamic content generation based on user input, database queries, or other server-side logic.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Object-Oriented Programming in PHP',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'MVC Architecture and Design Patterns',
                    'content' => 'Model-View-Controller (MVC) is an architectural pattern that separates application logic into three interconnected components. This separation promotes code organization, reusability, and maintainability in web applications.

                    The Model represents data and business logic. It handles data validation, database interactions, and business rules. Models should be independent of the user interface, making them reusable across different views or even different applications. In PHP applications, models typically contain methods for creating, reading, updating, and deleting data (CRUD operations).

                    The View handles the presentation layer - what users see and interact with. Views should contain minimal logic, focusing primarily on displaying data provided by controllers. Template engines like Twig separate presentation logic from business logic even further, allowing designers to work on templates without needing deep PHP knowledge.

                    The Controller acts as an intermediary between Models and Views. Controllers handle user input, process requests, interact with models to retrieve or modify data, and determine which view to display. Controllers coordinate the application flow but should remain thin, delegating complex business logic to models.

                    Additional design patterns commonly used in back-end development include Singleton (ensuring only one instance of a class exists), Factory (creating objects without specifying exact classes), and Observer (allowing objects to notify other objects about state changes).',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Introduction to Laravel Framework',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Laravel Routing and Middleware',
                    'content' => 'Laravel\'s routing system provides a clean, expressive way to define how your application responds to HTTP requests. Routes are typically defined in the routes/web.php file for web routes and routes/api.php for API routes.

                    Basic routes can be defined using static methods that correspond to HTTP verbs: Route::get(), Route::post(), Route::put(), Route::patch(), and Route::delete(). Route parameters allow dynamic segments in URLs, enclosed in curly braces. Optional parameters are denoted with a question mark, and you can specify regular expression constraints to validate parameter formats.

                    Route groups provide a way to share attributes across multiple routes, such as middleware, namespaces, or prefixes. This keeps your routing file organized and reduces duplication. Named routes allow you to generate URLs or redirects without hardcoding paths, making your application more maintainable when routes change.

                    Middleware provides a convenient mechanism for filtering HTTP requests entering your application. Common middleware use cases include authentication (ensuring users are logged in), authorization (checking if users have permission), CORS handling, and request/response transformation. Laravel includes several built-in middleware, and you can create custom middleware for application-specific needs.

                    Middleware can be applied globally (to all requests), to specific routes, or to route groups. The middleware pipeline processes requests in order, allowing each middleware to modify the request before passing it to the next middleware or returning early with a response.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Database Migrations and Eloquent ORM',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Authentication and Authorization in Laravel',
                    'content' => 'Authentication and authorization are critical security concepts in web applications. Authentication verifies who a user is (login process), while authorization determines what actions that authenticated user is allowed to perform.

                    Laravel provides robust authentication scaffolding out of the box. The built-in authentication system handles user registration, login, password reset, and email verification. Laravel\'s authentication is session-based by default but also supports token-based authentication for APIs through Laravel Passport or Sanctum.

                    The authentication process typically involves validating credentials against stored user data, creating a session for the user, and providing mechanisms to check if a user is authenticated throughout the application. Laravel\'s Auth facade and middleware make it easy to protect routes and access authenticated user information.

                    Authorization goes beyond authentication to control what specific users can do within your application. Laravel provides several authorization mechanisms: Gates (simple closure-based authorization), Policies (class-based authorization for specific models), and middleware-based authorization for route-level control.

                    Role-based access control (RBAC) is a common authorization pattern where users are assigned roles, and roles have specific permissions. This can be implemented using Laravel\'s authorization features combined with database relationships between users, roles, and permissions. Packages like Spatie Permission provide additional functionality for complex authorization scenarios.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'API Development with Laravel',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Testing in Laravel: Unit and Feature Tests',
                    'content' => 'Testing ensures your application works correctly and continues to work as you add new features or modify existing code. Laravel provides excellent testing support with PHPUnit integration and helpful testing utilities.

                    Unit tests focus on testing individual components in isolation, such as individual methods or classes. These tests are fast and help ensure that small pieces of your application work correctly. Unit tests should mock external dependencies to test only the specific component being tested.

                    Feature tests examine how multiple components work together, testing complete user workflows through your application. These tests make HTTP requests to your application and verify that the responses are correct, including status codes, response content, and database state changes.

                    Laravel provides testing utilities that make it easier to write tests: factory classes for generating test data, database transactions that automatically roll back after each test, and helper methods for making HTTP requests and asserting responses.

                    Test-driven development (TDD) is a development approach where you write tests before implementing functionality. This ensures that your code is testable and helps clarify requirements before writing implementation code. Even if you don\'t follow strict TDD, writing tests for critical functionality provides confidence when making changes and helps prevent regressions.

                    Continuous integration (CI) systems can automatically run your test suite when code changes, ensuring that new changes don\'t break existing functionality.',
                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Deployment and DevOps Basics',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

            ],

            // Game Developer

            'game-developer' => [

                [
                    'title' => 'Introduction to Game Development',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Game Development Fundamentals and Core Concepts',
                    'content' => 'Game development is a multidisciplinary field that combines programming, art, design, and mathematics to create interactive entertainment experiences. Understanding the core concepts is essential before diving into specific technologies or engines.

                    Games operate on a fundamental loop called the game loop, which typically consists of three main phases: input processing (handling player actions), update logic (modifying game state), and rendering (drawing the current state to the screen). This loop runs continuously, usually 30 to 60 times per second.

                    Key concepts include game objects (entities within the game world), sprites (2D images or animations), collision detection (determining when objects interact), physics simulation (realistic movement and interaction), and state management (tracking game progress, player stats, and world state).

                    Understanding different game genres and their specific requirements helps inform design decisions. Platform games focus on precise movement and level design, while RPGs emphasize character progression and narrative systems. Each genre has established conventions that players expect, but innovation often comes from creative combinations or subversions of these expectations.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Choosing Your Game Engine: Unity vs Unreal vs Godot',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Programming Languages for Game Development',
                    'content' => 'Different programming languages serve different purposes in game development, and your choice often depends on the platform, engine, and type of game you are creating.

                    C# is widely used with Unity, one of the most popular game engines. It offers a good balance of performance and ease of use, with strong object-oriented programming features and excellent debugging tools. C# is particularly well-suited for indie developers and smaller teams.

                    C++ remains the industry standard for high-performance games, especially AAA titles. It provides direct memory management and maximum performance optimization, making it ideal for games requiring intensive calculations or rendering. However, C++ has a steeper learning curve and longer development time.

                    JavaScript and TypeScript are increasingly popular for web-based games and can be used with engines like Phaser or for HTML5 game development. Python, while not typically used for final game production due to performance considerations, is excellent for prototyping, tools development, and learning game development concepts.

                    The key is choosing a language that matches your project requirements, team expertise, and target platforms rather than trying to use the "best" language in all situations.',

                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Unity Basics: Interface and Scene Setup',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'GameObjects, Components, and the Component System',
                    'content' => 'Unity\'s component-based architecture is fundamental to understanding how Unity games are structured. Every item in a Unity scene is a GameObject, which serves as a container for Components that define the object\'s behavior and properties.

                    GameObjects themselves are empty containers with only a Transform component by default. The Transform component defines the object\'s position, rotation, and scale in 3D space. All functionality is added through additional components like Mesh Renderer (for displaying 3D models), Rigidbody (for physics), Collider (for collision detection), or custom scripts.

                    This modular approach promotes reusability and flexibility. Instead of creating complex inheritance hierarchies, you compose objects by adding and removing components as needed. For example, a player character might have components for movement, health, inventory, and animation, each handling a specific aspect of functionality.

                    Understanding the component lifecycle (Awake, Start, Update, etc.) is crucial for writing effective Unity scripts. Components communicate through direct references, events, or Unity\'s messaging system, allowing for both tight coupling when needed and loose coupling for more maintainable code.',
                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Physics in Unity: Rigidbodies and Colliders',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Game Design Principles: Fun, Challenge, and Engagement',
                    'content' => 'Game design is the art and science of creating engaging, enjoyable experiences for players. Successful games balance several key principles that work together to create compelling gameplay.

                    The concept of "fun" in games often comes from meaningful choices, clear goals, and appropriate feedback. Players should understand what they are trying to achieve, have multiple viable strategies to reach their goals, and receive immediate, clear feedback about their progress and performance.

                    Challenge progression is crucial for maintaining player engagement. Games should start with simple challenges that teach basic mechanics, then gradually introduce complexity. The difficulty curve should match the player\'s growing skill level, avoiding frustration from overly difficult sections or boredom from overly easy ones.

                    Flow state occurs when players are fully immersed in the game experience, losing track of time and self-consciousness. This happens when the challenge level perfectly matches the player\'s skill level, creating a state of focused concentration and enjoyment.

                    Player agency - the feeling that choices matter and actions have consequences - is essential for engagement. Even in linear games, players should feel that their decisions and skills directly impact their success and the game experience.',
                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Creating Your First 2D Platformer Game',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Character Movement and Animation Systems',
                    'content' => 'Character movement is often the most important aspect of game feel, as it is the primary way players interact with the game world. Good movement systems feel responsive, predictable, and satisfying to control.

                    In 2D platformers, movement typically involves horizontal acceleration and deceleration, jumping with variable height based on input duration, and gravity application. Advanced systems might include coyote time (allowing jumps shortly after leaving a platform), jump buffering (registering jump input slightly before landing), and corner correction (automatically adjusting position to grab ledges).

                    Animation systems bring characters to life through visual feedback that matches player input. State machines are commonly used to manage different animation states (idle, running, jumping, falling) and transitions between them. The timing and feel of animations significantly impact how responsive and polished the game feels.

                    Integration between movement code and animation systems requires careful consideration of timing, blending, and state synchronization. Animation events can trigger sound effects, particle effects, or gameplay mechanics, while movement code can influence animation playback speed and blending parameters for more dynamic and responsive character behavior.',
                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Level Design Fundamentals',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Game Audio: Sound Effects and Music Integration',
                    'content' => 'Audio is a crucial but often underestimated aspect of game development that significantly impacts player experience and emotional engagement. Good game audio provides feedback, creates atmosphere, and enhances immersion.

                    Sound effects serve multiple purposes: they provide immediate feedback for player actions, communicate important game state information, and add impact to visual events. Effective sound design follows principles like matching audio intensity to visual intensity, using distinct sounds for different types of interactions, and avoiding audio fatigue through variation.

                    Music sets the emotional tone and can guide player emotions throughout the gameplay experience. Dynamic music systems that respond to gameplay events create more immersive experiences than static background tracks. This might involve layering different instrumental tracks based on game state, changing tempo during action sequences, or using leitmotifs for different characters or locations.

                    Technical considerations include audio compression for different platforms, 3D spatial audio for immersive experiences, and audio mixing to ensure all sounds are audible without overwhelming the player. Audio occlusion, reverb zones, and distance-based volume falloff add realism to 3D games and help players understand spatial relationships in the game world.',
                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'User Interface and User Experience in Games',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

                [
                    'title' => 'Game Testing and Quality Assurance',
                    'content' => 'Testing is an essential phase of game development that ensures your game functions correctly, provides a good user experience, and is free from critical bugs. Game testing involves multiple types of testing, each serving different purposes.

                    Functionality testing verifies that all game features work as intended. This includes testing game mechanics, user interface elements, save/load systems, and platform-specific features. Systematic testing approaches help ensure comprehensive coverage of all game systems and edge cases.

                    Playtesting focuses on the player experience rather than technical functionality. Playtests reveal whether the game is fun, whether difficulty progression is appropriate, and whether players understand the mechanics without extensive explanation. Observing players during playtests often reveals issues that developers, who are too familiar with the game, might miss.

                    Performance testing ensures the game runs smoothly on target hardware, maintaining consistent frame rates and acceptable loading times. This is particularly important for mobile games or games targeting a wide range of hardware specifications.

                    Bug tracking and prioritization are crucial for managing the testing process. Not all bugs are equally important - game-breaking bugs need immediate attention, while minor visual glitches might be addressed later. Effective bug reporting includes reproduction steps, platform information, and severity assessment.',
                    'type' => 'text',
                    'video_source' => null
                ],

                [
                    'title' => 'Publishing Your Game: Platforms and Marketing Basics',
                    'content' => $placeholderVideoUrl,
                    'type' => 'video',
                    'video_source' => 'upload'
                ],

            ],

        ];

        // Iterate over each course and its classes.

        foreach ($lessonsBySlug as $slug => $lessons) {

            $course = Course::where('slug', $slug)->first();

            if (!$course) {
                continue;
            }

            $order = 1;

            foreach ($lessons as $lessonData) {

                Lesson::create([
                    'course_id' => $course->id,
                    'order' => $order++,
                    'title' => $lessonData['title'],
                    'content' => $lessonData['content'],
                    'type' => $lessonData['type'],
                    'video_source' => $lessonData['video_source'],
                ]);

            }

        }

    }

}