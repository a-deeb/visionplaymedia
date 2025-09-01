<?php
session_start();
require_once '../vendor/autoload.php';

// Security configuration
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', password_hash('visionplay2024!', PASSWORD_DEFAULT));
define('SESSION_TIMEOUT', 3600); // 1 hour

// Check if user is logged in
function isLoggedIn() {
    if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
        return false;
    }
    
    if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
        session_destroy();
        return false;
    }
    
    return true;
}

// Login handler
if ($_POST && isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if ($username === ADMIN_USERNAME && password_verify($password, ADMIN_PASSWORD_HASH)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['login_time'] = time();
        header('Location: index.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}

// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Content management functions
function getContent($section) {
    $file = "../data/content/{$section}.json";
    if (file_exists($file)) {
        return json_decode(file_get_contents($file), true);
    }
    return [];
}

function saveContent($section, $content) {
    $dir = "../data/content";
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    
    $file = "{$dir}/{$section}.json";
    return file_put_contents($file, json_encode($content, JSON_PRETTY_PRINT));
}

// Handle content updates
if ($_POST && isset($_POST['action']) && isLoggedIn()) {
    $action = $_POST['action'];
    
    switch ($action) {
        case 'update_hero':
            $content = [
                'title' => $_POST['title'] ?? '',
                'subtitle' => $_POST['subtitle'] ?? '',
                'description' => $_POST['description'] ?? '',
                'button1_text' => $_POST['button1_text'] ?? '',
                'button1_link' => $_POST['button1_link'] ?? '',
                'button2_text' => $_POST['button2_text'] ?? '',
                'button2_link' => $_POST['button2_link'] ?? ''
            ];
            if (saveContent('hero', $content)) {
                $success = 'Hero section updated successfully!';
            } else {
                $error = 'Failed to update hero section.';
            }
            break;
            
        case 'update_services':
            $services = [];
            foreach ($_POST['services'] as $index => $service) {
                if (!empty($service['title'])) {
                    $services[] = [
                        'title' => $service['title'],
                        'description' => $service['description'],
                        'features' => array_filter(explode("\n", $service['features']))
                    ];
                }
            }
            if (saveContent('services', $services)) {
                $success = 'Services updated successfully!';
            } else {
                $error = 'Failed to update services.';
            }
            break;
            
        case 'update_about':
            $content = [
                'title' => $_POST['title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'stats' => [
                    'stores' => $_POST['stores'] ?? '',
                    'clients' => $_POST['clients'] ?? '',
                    'revenue' => $_POST['revenue'] ?? '',
                    'support' => $_POST['support'] ?? ''
                ]
            ];
            if (saveContent('about', $content)) {
                $success = 'About section updated successfully!';
            } else {
                $error = 'Failed to update about section.';
            }
            break;
            
        case 'update_contact':
            $content = [
                'address' => $_POST['address'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'hours' => $_POST['hours'] ?? ''
            ];
            if (saveContent('contact', $content)) {
                $success = 'Contact information updated successfully!';
            } else {
                $error = 'Failed to update contact information.';
            }
            break;
    }
}

// Get current content
$hero = getContent('hero');
$services = getContent('services');
$about = getContent('about');
$contact = getContent('contact');

// Set default content if empty
if (empty($hero)) {
    $hero = [
        'title' => 'Complete Ecommerce Solutions From A to Z',
        'subtitle' => 'Transform Your Digital Presence',
        'description' => 'We build, optimize, and scale your ecommerce business across all major platforms including eBay, Amazon, Shopify, and custom marketplaces. Plus, we handle your Canadian shipping brokerage needs.',
        'button1_text' => 'Explore Services',
        'button1_link' => '#services',
        'button2_text' => 'Free Consultation',
        'button2_link' => '#contact'
    ];
}

if (empty($services)) {
    $services = [
        [
            'title' => 'Ecommerce Development',
            'description' => 'Custom online stores built for conversion and growth',
            'features' => ['Shopify & WooCommerce', 'Custom Marketplaces', 'Mobile-First Design', 'Payment Integration']
        ],
        [
            'title' => 'Multi-Platform Selling',
            'description' => 'Expand your reach across all major marketplaces',
            'features' => ['eBay Store Setup', 'Amazon FBA', 'Walmart Marketplace', 'Etsy Integration']
        ],
        [
            'title' => 'Canadian Shipping Brokerage',
            'description' => 'Streamlined shipping solutions for Canadian businesses',
            'features' => ['Customs Clearance', 'Multi-Carrier Options', 'Real-time Tracking', 'Cost Optimization']
        ],
        [
            'title' => 'Ecommerce Optimization',
            'description' => 'Boost conversions and maximize your online revenue',
            'features' => ['Conversion Rate Optimization', 'SEO & Marketing', 'Analytics & Reporting', 'Performance Tuning']
        ]
    ];
}

if (empty($about)) {
    $about = [
        'title' => 'About Vision Play Media',
        'description' => 'We are Canada\'s premier ecommerce development and shipping brokerage company, specializing in building complete online business solutions from the ground up. With expertise across all major platforms and deep knowledge of Canadian shipping regulations, we help businesses scale their online presence efficiently and cost-effectively.',
        'stats' => [
            'stores' => '500+',
            'clients' => '50+',
            'revenue' => '$10M+',
            'support' => '24/7'
        ]
    ];
}

if (empty($contact)) {
    $contact = [
        'address' => 'Toronto, Ontario, Canada',
        'email' => 'hello@visionplaymedia.com',
        'phone' => '+1 (416) 555-0123',
        'hours' => 'Monday - Friday: 9:00 AM - 6:00 PM EST'
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vision Play Media - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <?php if (!isLoggedIn()): ?>
        <!-- Login Form -->
        <div class="min-h-screen flex items-center justify-center">
            <div class="max-w-md w-full space-y-8">
                <div class="text-center">
                    <h2 class="text-3xl font-bold text-gray-900">Vision Play Media</h2>
                    <p class="mt-2 text-sm text-gray-600">Admin Panel</p>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form class="mt-8 space-y-6" method="POST">
                    <div class="rounded-md shadow-sm -space-y-px">
                        <div>
                            <label for="username" class="sr-only">Username</label>
                            <input id="username" name="username" type="text" required 
                                   class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" 
                                   placeholder="Username">
                        </div>
                        <div>
                            <label for="password" class="sr-only">Password</label>
                            <input id="password" name="password" type="password" required 
                                   class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" 
                                   placeholder="Password">
                        </div>
                    </div>
                    
                    <div>
                        <button type="submit" 
                                class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Sign in
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <!-- Admin Dashboard -->
        <div class="min-h-screen bg-gray-50">
            <!-- Header -->
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center py-6">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Vision Play Media</h1>
                            <p class="text-sm text-gray-600">Content Management System</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-sm text-gray-600">Welcome, Admin</span>
                            <a href="?logout=1" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                <?php if (isset($success)): ?>
                    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Hero Section -->
                <div class="bg-white shadow rounded-lg mb-6">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            <i class="fas fa-star text-blue-600 mr-2"></i>
                            Hero Section
                        </h3>
                        <form method="POST">
                            <input type="hidden" name="action" value="update_hero">
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Main Title</label>
                                    <input type="text" name="title" value="<?php echo htmlspecialchars($hero['title']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Subtitle</label>
                                    <input type="text" name="subtitle" value="<?php echo htmlspecialchars($hero['subtitle']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea name="description" rows="3" 
                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"><?php echo htmlspecialchars($hero['description']); ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Button 1 Text</label>
                                    <input type="text" name="button1_text" value="<?php echo htmlspecialchars($hero['button1_text']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Button 1 Link</label>
                                    <input type="text" name="button1_link" value="<?php echo htmlspecialchars($hero['button1_link']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Button 2 Text</label>
                                    <input type="text" name="button2_text" value="<?php echo htmlspecialchars($hero['button2_text']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Button 2 Link</label>
                                    <input type="text" name="button2_link" value="<?php echo htmlspecialchars($hero['button2_link']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    Update Hero Section
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Services Section -->
                <div class="bg-white shadow rounded-lg mb-6">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            <i class="fas fa-cogs text-green-600 mr-2"></i>
                            Services Section
                        </h3>
                        <form method="POST">
                            <input type="hidden" name="action" value="update_services">
                            <div id="services-container">
                                <?php foreach ($services as $index => $service): ?>
                                    <div class="service-item border border-gray-200 rounded-lg p-4 mb-4">
                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Service Title</label>
                                                <input type="text" name="services[<?php echo $index; ?>][title]" 
                                                       value="<?php echo htmlspecialchars($service['title']); ?>" 
                                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                                <input type="text" name="services[<?php echo $index; ?>][description]" 
                                                       value="<?php echo htmlspecialchars($service['description']); ?>" 
                                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700">Features (one per line)</label>
                                                <textarea name="services[<?php echo $index; ?>][features]" rows="4" 
                                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"><?php echo htmlspecialchars(implode("\n", $service['features'])); ?></textarea>
                                            </div>
                                        </div>
                                        <button type="button" class="remove-service mt-2 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                            Remove Service
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" id="add-service" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium mb-4">
                                Add New Service
                            </button>
                            <div class="mt-6">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    Update Services
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- About Section -->
                <div class="bg-white shadow rounded-lg mb-6">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            <i class="fas fa-info-circle text-purple-600 mr-2"></i>
                            About Section
                        </h3>
                        <form method="POST">
                            <input type="hidden" name="action" value="update_about">
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Title</label>
                                    <input type="text" name="title" value="<?php echo htmlspecialchars($about['title']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea name="description" rows="4" 
                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"><?php echo htmlspecialchars($about['description']); ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Ecommerce Stores Built</label>
                                    <input type="text" name="stores" value="<?php echo htmlspecialchars($about['stats']['stores']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Canadian Clients</label>
                                    <input type="text" name="clients" value="<?php echo htmlspecialchars($about['stats']['clients']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Revenue Generated</label>
                                    <input type="text" name="revenue" value="<?php echo htmlspecialchars($about['stats']['revenue']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Support</label>
                                    <input type="text" name="support" value="<?php echo htmlspecialchars($about['stats']['support']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    Update About Section
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Contact Section -->
                <div class="bg-white shadow rounded-lg mb-6">
                    <div class="px-4 py-5 sm:p-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                            <i class="fas fa-envelope text-red-600 mr-2"></i>
                            Contact Information
                        </h3>
                        <form method="POST">
                            <input type="hidden" name="action" value="update_contact">
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Address</label>
                                    <input type="text" name="address" value="<?php echo htmlspecialchars($contact['address']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" name="email" value="<?php echo htmlspecialchars($contact['email']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                                    <input type="text" name="phone" value="<?php echo htmlspecialchars($contact['phone']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Business Hours</label>
                                    <input type="text" name="hours" value="<?php echo htmlspecialchars($contact['hours']); ?>" 
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                </div>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                    Update Contact Information
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>

        <script>
            // Add new service functionality
            document.getElementById('add-service').addEventListener('click', function() {
                const container = document.getElementById('services-container');
                const serviceCount = container.children.length;
                const newService = document.createElement('div');
                newService.className = 'service-item border border-gray-200 rounded-lg p-4 mb-4';
                newService.innerHTML = `
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Service Title</label>
                            <input type="text" name="services[${serviceCount}][title]" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <input type="text" name="services[${serviceCount}][description]" 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Features (one per line)</label>
                            <textarea name="services[${serviceCount}][features]" rows="4" 
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                        </div>
                    </div>
                    <button type="button" class="remove-service mt-2 bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                        Remove Service
                    </button>
                `;
                container.appendChild(newService);
            });

            // Remove service functionality
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-service')) {
                    e.target.parentElement.remove();
                }
            });
        </script>
    <?php endif; ?>
</body>
</html>
