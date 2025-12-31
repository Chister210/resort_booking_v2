<?php
require_once 'admin-config.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('admin-login.php');
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_general'])) {
        // Update general settings (you can add these to database later)
        $site_name = $_POST['site_name'];
        $site_description = $_POST['site_description'];
        $contact_email = $_POST['contact_email'];
        $contact_phone = $_POST['contact_phone'];

        // For now, we'll just show success message
        $success_message = "General settings updated successfully!";
    }

    if (isset($_POST['update_payment'])) {
        // Update payment settings
        $stripe_public_key = $_POST['stripe_public_key'];
        $stripe_secret_key = $_POST['stripe_secret_key'];
        $paypal_client_id = $_POST['paypal_client_id'];
        $paypal_secret = $_POST['paypal_secret'];
        $gcash_app_id = $_POST['gcash_app_id'];
        $gcash_secret_key = $_POST['gcash_secret_key'];
        $paymaya_public_key = $_POST['paymaya_public_key'];
        $paymaya_secret_key = $_POST['paymaya_secret_key'];

        $success_message = "Payment settings updated successfully!";
    }

    if (isset($_POST['update_email'])) {
        // Update email settings
        $smtp_host = $_POST['smtp_host'];
        $smtp_port = $_POST['smtp_port'];
        $smtp_username = $_POST['smtp_username'];
        $smtp_password = $_POST['smtp_password'];

        $success_message = "Email settings updated successfully!";
    }
}

// Get current settings (placeholder - in real app, fetch from database)
$current_settings = [
    'site_name' => 'Bahandi sa Baybayon Resort',
    'site_description' => 'World-class surfing destination in Davao Oriental, Philippines',
    'contact_email' => 'info@dahicansurfresort.com',
    'contact_phone' => '+1 (555) 123-4567',
    'stripe_public_key' => '',
    'stripe_secret_key' => '',
    'paypal_client_id' => '',
    'paypal_secret' => '',
    'gcash_app_id' => '',
    'gcash_secret_key' => '',
    'paymaya_public_key' => '',
    'paymaya_secret_key' => '',
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => '587',
    'smtp_username' => '',
    'smtp_password' => ''
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - Bahandi sa Baybayon Resort Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-orange-50 to-orange-100 min-h-screen">
    <?php include 'admin-header.php'; ?>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">System Settings</h1>
            <p class="text-gray-600">Configure your resort booking system settings</p>
        </div>

        <!-- Success Message -->
        <?php if (isset($success_message)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <i class="fas fa-check-circle mr-2"></i><?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <!-- Settings Tabs -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="border-b border-gray-200">
                <nav class="flex">
                    <button onclick="showTab('general')" class="tab-button active px-6 py-4 text-sm font-medium text-orange-600 border-b-2 border-orange-600">
                        <i class="fas fa-cog mr-2"></i>General
                    </button>
                    <button onclick="showTab('payment')" class="tab-button px-6 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-gray-700 hover:border-gray-300">
                        <i class="fas fa-credit-card mr-2"></i>Payment
                    </button>
                    <button onclick="showTab('email')" class="tab-button px-6 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-gray-700 hover:border-gray-300">
                        <i class="fas fa-envelope mr-2"></i>Email
                    </button>
                    <button onclick="showTab('security')" class="tab-button px-6 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent hover:text-gray-700 hover:border-gray-300">
                        <i class="fas fa-shield-alt mr-2"></i>Security
                    </button>
                </nav>
            </div>

            <!-- General Settings -->
            <div id="general-tab" class="tab-content p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">General Settings</h2>
                <form method="POST">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="site_name" class="block text-sm font-medium text-gray-700 mb-2">Site Name</label>
                            <input type="text" id="site_name" name="site_name" value="<?php echo htmlspecialchars($current_settings['site_name']); ?>"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <div>
                            <label for="contact_email" class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
                            <input type="email" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($current_settings['contact_email']); ?>"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <div class="md:col-span-2">
                            <label for="site_description" class="block text-sm font-medium text-gray-700 mb-2">Site Description</label>
                            <textarea id="site_description" name="site_description" rows="3"
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"><?php echo htmlspecialchars($current_settings['site_description']); ?></textarea>
                        </div>

                        <div>
                            <label for="contact_phone" class="block text-sm font-medium text-gray-700 mb-2">Contact Phone</label>
                            <input type="tel" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($current_settings['contact_phone']); ?>"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" name="update_general" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <i class="fas fa-save mr-2"></i>Save General Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- Payment Settings -->
            <div id="payment-tab" class="tab-content p-6 hidden">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Payment Gateway Settings</h2>
                <form method="POST">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Stripe Settings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="stripe_public_key" class="block text-sm font-medium text-gray-700 mb-2">Stripe Public Key</label>
                                <input type="password" id="stripe_public_key" name="stripe_public_key" value="<?php echo htmlspecialchars($current_settings['stripe_public_key']); ?>"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>

                            <div>
                                <label for="stripe_secret_key" class="block text-sm font-medium text-gray-700 mb-2">Stripe Secret Key</label>
                                <input type="password" id="stripe_secret_key" name="stripe_secret_key" value="<?php echo htmlspecialchars($current_settings['stripe_secret_key']); ?>"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">PayPal Settings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="paypal_client_id" class="block text-sm font-medium text-gray-700 mb-2">PayPal Client ID</label>
                                <input type="password" id="paypal_client_id" name="paypal_client_id" value="<?php echo htmlspecialchars($current_settings['paypal_client_id']); ?>"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>

                            <div>
                                <label for="paypal_secret" class="block text-sm font-medium text-gray-700 mb-2">PayPal Secret</label>
                                <input type="password" id="paypal_secret" name="paypal_secret" value="<?php echo htmlspecialchars($current_settings['paypal_secret']); ?>"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">GCash Settings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="gcash_app_id" class="block text-sm font-medium text-gray-700 mb-2">GCash App ID</label>
                                <input type="password" id="gcash_app_id" name="gcash_app_id" value="<?php echo htmlspecialchars($current_settings['gcash_app_id'] ?? ''); ?>"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>

                            <div>
                                <label for="gcash_secret_key" class="block text-sm font-medium text-gray-700 mb-2">GCash Secret Key</label>
                                <input type="password" id="gcash_secret_key" name="gcash_secret_key" value="<?php echo htmlspecialchars($current_settings['gcash_secret_key'] ?? ''); ?>"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">Configure your GCash API credentials for mobile wallet payments</p>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">PayMaya Settings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="paymaya_public_key" class="block text-sm font-medium text-gray-700 mb-2">PayMaya Public Key</label>
                                <input type="password" id="paymaya_public_key" name="paymaya_public_key" value="<?php echo htmlspecialchars($current_settings['paymaya_public_key'] ?? ''); ?>"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>

                            <div>
                                <label for="paymaya_secret_key" class="block text-sm font-medium text-gray-700 mb-2">PayMaya Secret Key</label>
                                <input type="password" id="paymaya_secret_key" name="paymaya_secret_key" value="<?php echo htmlspecialchars($current_settings['paymaya_secret_key'] ?? ''); ?>"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-2">Configure your PayMaya API credentials for digital wallet payments</p>
                    </div>

                    <div class="mt-6">
                        <button type="submit" name="update_payment" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <i class="fas fa-save mr-2"></i>Save Payment Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- Email Settings -->
            <div id="email-tab" class="tab-content p-6 hidden">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Email Configuration</h2>
                <form method="POST">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="smtp_host" class="block text-sm font-medium text-gray-700 mb-2">SMTP Host</label>
                            <input type="text" id="smtp_host" name="smtp_host" value="<?php echo htmlspecialchars($current_settings['smtp_host']); ?>"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <div>
                            <label for="smtp_port" class="block text-sm font-medium text-gray-700 mb-2">SMTP Port</label>
                            <input type="number" id="smtp_port" name="smtp_port" value="<?php echo htmlspecialchars($current_settings['smtp_port']); ?>"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <div>
                            <label for="smtp_username" class="block text-sm font-medium text-gray-700 mb-2">SMTP Username</label>
                            <input type="text" id="smtp_username" name="smtp_username" value="<?php echo htmlspecialchars($current_settings['smtp_username']); ?>"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <div>
                            <label for="smtp_password" class="block text-sm font-medium text-gray-700 mb-2">SMTP Password</label>
                            <input type="password" id="smtp_password" name="smtp_password" value="<?php echo htmlspecialchars($current_settings['smtp_password']); ?>"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" name="update_email" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <i class="fas fa-save mr-2"></i>Save Email Settings
                        </button>
                    </div>
                </form>
            </div>

            <!-- Security Settings -->
            <div id="security-tab" class="tab-content p-6 hidden">
                <h2 class="text-xl font-semibold text-gray-900 mb-6">Security Settings</h2>

                <div class="space-y-6">
                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800">Security Recommendations</h3>
                                <div class="mt-2 text-sm text-yellow-700">
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>Use strong, unique passwords for all accounts</li>
                                        <li>Enable two-factor authentication when available</li>
                                        <li>Regularly update your software and dependencies</li>
                                        <li>Use HTTPS for secure data transmission</li>
                                        <li>Regularly backup your database and files</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white border border-gray-200 rounded-md p-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Password Policy</h3>
                            <p class="text-sm text-gray-600 mb-4">Configure password requirements for user accounts.</p>
                            <button onclick="openPasswordPolicyModal()" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <i class="fas fa-cog mr-2"></i>Configure
                            </button>
                        </div>

                        <div class="bg-white border border-gray-200 rounded-md p-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Session Management</h3>
                            <p class="text-sm text-gray-600 mb-4">Manage user session timeouts and security.</p>
                            <button onclick="openSessionManagementModal()" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <i class="fas fa-clock mr-2"></i>Configure
                            </button>
                        </div>

                        <div class="bg-white border border-gray-200 rounded-md p-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">IP Whitelisting</h3>
                            <p class="text-sm text-gray-600 mb-4">Restrict admin access to specific IP addresses.</p>
                            <button onclick="openIPWhitelistModal()" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <i class="fas fa-network-wired mr-2"></i>Configure
                            </button>
                        </div>

                        <div class="bg-white border border-gray-200 rounded-md p-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Security Logs</h3>
                            <p class="text-sm text-gray-600 mb-4">View and monitor security-related events.</p>
                            <button onclick="openSecurityLogsModal()" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <i class="fas fa-file-alt mr-2"></i>View Logs
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Policy Modal -->
    <div id="passwordPolicyModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-key mr-3 text-orange-600"></i>Password Policy Configuration
                    </h3>
                    <button onclick="closePasswordPolicyModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="passwordPolicyForm" onsubmit="savePasswordPolicy(event)">
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" id="require_uppercase" name="require_uppercase" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">Require uppercase letters (A-Z)</span>
                                </label>
                            </div>
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" id="require_lowercase" name="require_lowercase" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">Require lowercase letters (a-z)</span>
                                </label>
                            </div>
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" id="require_numbers" name="require_numbers" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">Require numbers (0-9)</span>
                                </label>
                            </div>
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" id="require_special" name="require_special" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">Require special characters (!@#$%^&*)</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="min_length" class="block text-sm font-medium text-gray-700 mb-2">Minimum Password Length</label>
                            <input type="number" id="min_length" name="min_length" min="6" max="32" value="8"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <div>
                            <label for="password_history" class="block text-sm font-medium text-gray-700 mb-2">Password History (prevent reuse of last N passwords)</label>
                            <input type="number" id="password_history" name="password_history" min="0" max="10" value="3"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <div>
                            <label for="max_attempts" class="block text-sm font-medium text-gray-700 mb-2">Maximum Login Attempts Before Lockout</label>
                            <input type="number" id="max_attempts" name="max_attempts" min="3" max="10" value="5"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" onclick="closePasswordPolicyModal()" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                            Cancel
                        </button>
                        <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700">
                            <i class="fas fa-save mr-2"></i>Save Policy
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Session Management Modal -->
    <div id="sessionManagementModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-clock mr-3 text-green-600"></i>Session Management Configuration
                    </h3>
                    <button onclick="closeSessionManagementModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="sessionManagementForm" onsubmit="saveSessionManagement(event)">
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="session_timeout" class="block text-sm font-medium text-gray-700 mb-2">Session Timeout (minutes)</label>
                                <input type="number" id="session_timeout" name="session_timeout" min="5" max="480" value="30"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                                <p class="text-xs text-gray-500 mt-1">Users will be logged out after this period of inactivity</p>
                            </div>

                            <div>
                                <label for="remember_me_days" class="block text-sm font-medium text-gray-700 mb-2">Remember Me Duration (days)</label>
                                <input type="number" id="remember_me_days" name="remember_me_days" min="1" max="365" value="30"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" id="force_https" name="force_https" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">Force HTTPS for all connections</span>
                                </label>
                            </div>

                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" id="enable_session_regeneration" name="enable_session_regeneration" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">Regenerate session ID on login</span>
                                </label>
                            </div>

                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" id="track_failed_logins" name="track_failed_logins" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">Track and log failed login attempts</span>
                                </label>
                            </div>

                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" id="enable_concurrent_sessions" name="enable_concurrent_sessions" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                                    <span class="ml-2 text-sm text-gray-700">Allow multiple concurrent sessions per user</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label for="max_concurrent_sessions" class="block text-sm font-medium text-gray-700 mb-2">Maximum Concurrent Sessions per User</label>
                            <input type="number" id="max_concurrent_sessions" name="max_concurrent_sessions" min="1" max="10" value="3"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end space-x-3">
                        <button type="button" onclick="closeSessionManagementModal()" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                            Cancel
                        </button>
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                            <i class="fas fa-save mr-2"></i>Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- IP Whitelist Modal -->
    <div id="ipWhitelistModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-network-wired mr-3 text-purple-600"></i>IP Whitelist Configuration
                    </h3>
                    <button onclick="closeIPWhitelistModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="mb-4">
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" id="enable_ip_whitelist" name="enable_ip_whitelist" onchange="toggleIPWhitelist()"
                                   class="rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                            <span class="ml-2 text-sm font-medium text-gray-700">Enable IP Whitelist for Admin Access</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">When enabled, only whitelisted IP addresses can access admin functions</p>
                </div>

                <div id="ipWhitelistSection" class="space-y-4">
                    <div class="border border-gray-200 rounded-md p-4">
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Whitelisted IP Addresses</h4>
                        <div id="ipList" class="space-y-2">
                            <!-- IP addresses will be loaded here -->
                        </div>

                        <div class="mt-4 flex space-x-2">
                            <input type="text" id="newIP" placeholder="192.168.1.100" pattern="^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$"
                                   class="flex-1 border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                            <button onclick="addIP()" class="bg-orange-600 text-white px-3 py-2 rounded-md hover:bg-orange-700 text-sm">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="text-sm font-medium text-yellow-800">Important Notes</h4>
                                <ul class="mt-2 text-sm text-yellow-700 list-disc list-inside space-y-1">
                                    <li>Make sure to add your current IP address to avoid being locked out</li>
                                    <li>You can use CIDR notation (e.g., 192.168.1.0/24) for IP ranges</li>
                                    <li>Changes take effect immediately after saving</li>
                                    <li>Keep at least one valid IP in the whitelist</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeIPWhitelistModal()" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                        Cancel
                    </button>
                    <button onclick="saveIPWhitelist()" class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700">
                        <i class="fas fa-save mr-2"></i>Save Whitelist
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Security Logs Modal -->
    <div id="securityLogsModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-file-alt mr-3 text-red-600"></i>Security Logs
                    </h3>
                    <button onclick="closeSecurityLogsModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="mb-4 flex flex-wrap gap-4">
                    <select id="logType" onchange="filterLogs()" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="all">All Events</option>
                        <option value="login">Login Attempts</option>
                        <option value="failed_login">Failed Logins</option>
                        <option value="admin_access">Admin Access</option>
                        <option value="password_change">Password Changes</option>
                        <option value="suspicious">Suspicious Activity</option>
                    </select>

                    <select id="logPeriod" onchange="filterLogs()" class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500">
                        <option value="24h">Last 24 Hours</option>
                        <option value="7d">Last 7 Days</option>
                        <option value="30d">Last 30 Days</option>
                        <option value="all">All Time</option>
                    </select>

                    <button onclick="refreshLogs()" class="bg-orange-600 text-white px-3 py-2 rounded-md hover:bg-orange-700 text-sm">
                        <i class="fas fa-sync-alt mr-1"></i>Refresh
                    </button>

                    <button onclick="exportLogs()" class="bg-green-600 text-white px-3 py-2 rounded-md hover:bg-green-700 text-sm">
                        <i class="fas fa-download mr-1"></i>Export
                    </button>
                </div>

                <div class="bg-gray-50 border border-gray-200 rounded-md">
                    <div class="max-h-96 overflow-y-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100 sticky top-0">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User/IP</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                                </tr>
                            </thead>
                            <tbody id="securityLogsTable" class="bg-white divide-y divide-gray-200">
                                <!-- Logs will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4 text-sm text-gray-600">
                    <p>Showing <span id="logsCount">0</span> security events</p>
                </div>

                <div class="mt-6 flex justify-end">
                    <button onclick="closeSecurityLogsModal()" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.add('hidden'));

            // Remove active class from all buttons
            const buttons = document.querySelectorAll('.tab-button');
            buttons.forEach(button => {
                button.classList.remove('text-orange-600', 'border-orange-600');
                button.classList.add('text-gray-500', 'border-transparent');
            });

            // Show selected tab
            document.getElementById(tabName + '-tab').classList.remove('hidden');

            // Add active class to clicked button
            event.target.classList.add('text-orange-600', 'border-orange-600');
            event.target.classList.remove('text-gray-500', 'border-transparent');
        }
        function openPasswordPolicyModal() {
            document.getElementById('passwordPolicyModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            loadPasswordPolicySettings();
        }

        function closePasswordPolicyModal() {
            document.getElementById('passwordPolicyModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function loadPasswordPolicySettings() {
            // Load current settings (placeholder - in real app, fetch from server)
            const settings = {
                require_uppercase: true,
                require_lowercase: true,
                require_numbers: true,
                require_special: false,
                min_length: 8,
                password_history: 3,
                max_attempts: 5
            };

            Object.keys(settings).forEach(key => {
                const element = document.getElementById(key);
                if (element.type === 'checkbox') {
                    element.checked = settings[key];
                } else {
                    element.value = settings[key];
                }
            });
        }

        function savePasswordPolicy(event) {
            event.preventDefault();

            const formData = new FormData(event.target);
            const settings = Object.fromEntries(formData.entries());

            // Convert checkbox values to boolean
            ['require_uppercase', 'require_lowercase', 'require_numbers', 'require_special'].forEach(key => {
                settings[key] = formData.has(key);
            });

            // Here you would send to server
            console.log('Saving password policy:', settings);

            // Show success message
            alert('Password policy settings saved successfully!');
            closePasswordPolicyModal();
        }

        // Session Management Functions
        function openSessionManagementModal() {
            document.getElementById('sessionManagementModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            loadSessionManagementSettings();
        }

        function closeSessionManagementModal() {
            document.getElementById('sessionManagementModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function loadSessionManagementSettings() {
            // Load current settings (placeholder)
            const settings = {
                session_timeout: 30,
                remember_me_days: 30,
                force_https: true,
                enable_session_regeneration: true,
                track_failed_logins: true,
                enable_concurrent_sessions: false,
                max_concurrent_sessions: 3
            };

            Object.keys(settings).forEach(key => {
                const element = document.getElementById(key);
                if (element.type === 'checkbox') {
                    element.checked = settings[key];
                } else {
                    element.value = settings[key];
                }
            });
        }

        function saveSessionManagement(event) {
            event.preventDefault();

            const formData = new FormData(event.target);
            const settings = Object.fromEntries(formData.entries());

            // Convert checkbox values to boolean
            ['force_https', 'enable_session_regeneration', 'track_failed_logins', 'enable_concurrent_sessions'].forEach(key => {
                settings[key] = formData.has(key);
            });

            console.log('Saving session management:', settings);
            alert('Session management settings saved successfully!');
            closeSessionManagementModal();
        }

        // IP Whitelist Functions
        function openIPWhitelistModal() {
            document.getElementById('ipWhitelistModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            loadIPWhitelistSettings();
        }

        function closeIPWhitelistModal() {
            document.getElementById('ipWhitelistModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function loadIPWhitelistSettings() {
            // Load current settings
            const enabled = false; // placeholder
            const ips = ['192.168.1.100', '10.0.0.1']; // placeholder

            document.getElementById('enable_ip_whitelist').checked = enabled;
            toggleIPWhitelist();

            const ipList = document.getElementById('ipList');
            ipList.innerHTML = '';
            ips.forEach(ip => addIPToList(ip));
        }

        function toggleIPWhitelist() {
            const enabled = document.getElementById('enable_ip_whitelist').checked;
            const section = document.getElementById('ipWhitelistSection');
            section.style.display = enabled ? 'block' : 'none';
        }

        function addIP() {
            const newIP = document.getElementById('newIP').value.trim();
            if (!newIP) return;

            // Basic IP validation
            const ipRegex = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
            if (!ipRegex.test(newIP)) {
                alert('Please enter a valid IP address');
                return;
            }

            addIPToList(newIP);
            document.getElementById('newIP').value = '';
        }

        function addIPToList(ip) {
            const ipList = document.getElementById('ipList');
            const ipItem = document.createElement('div');
            ipItem.className = 'flex items-center justify-between bg-gray-50 px-3 py-2 rounded';
            ipItem.innerHTML = `
                <span class="text-sm font-mono">${ip}</span>
                <button onclick="removeIP(this)" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            ipList.appendChild(ipItem);
        }

        function removeIP(button) {
            button.closest('.flex').remove();
        }

        function saveIPWhitelist() {
            const enabled = document.getElementById('enable_ip_whitelist').checked;
            const ips = Array.from(document.querySelectorAll('#ipList span')).map(span => span.textContent);

            console.log('Saving IP whitelist:', { enabled, ips });
            alert('IP whitelist settings saved successfully!');
            closeIPWhitelistModal();
        }

        // Security Logs Functions
        function openSecurityLogsModal() {
            document.getElementById('securityLogsModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            loadSecurityLogs();
        }

        function closeSecurityLogsModal() {
            document.getElementById('securityLogsModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function loadSecurityLogs() {
            // Mock security logs data
            const logs = [
                {
                    time: '2025-11-29 14:30:25',
                    event: 'Successful Login',
                    user_ip: 'admin / 192.168.1.100',
                    details: 'Admin dashboard access'
                },
                {
                    time: '2025-11-29 14:25:10',
                    event: 'Failed Login Attempt',
                    user_ip: 'unknown / 203.0.113.1',
                    details: 'Invalid credentials for user: admin'
                },
                {
                    time: '2025-11-29 14:20:45',
                    event: 'Password Changed',
                    user_ip: 'admin / 192.168.1.100',
                    details: 'Password updated successfully'
                },
                {
                    time: '2025-11-29 14:15:30',
                    event: 'Suspicious Activity',
                    user_ip: 'unknown / 198.51.100.1',
                    details: 'Multiple failed login attempts'
                }
            ];

            const tableBody = document.getElementById('securityLogsTable');
            tableBody.innerHTML = '';

            logs.forEach(log => {
                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';

                const eventClass = log.event.includes('Failed') || log.event.includes('Suspicious') ? 'text-red-600' :
                                 log.event.includes('Successful') ? 'text-green-600' : 'text-orange-600';

                row.innerHTML = `
                    <td class="px-4 py-3 text-sm text-gray-900">${log.time}</td>
                    <td class="px-4 py-3 text-sm ${eventClass} font-medium">${log.event}</td>
                    <td class="px-4 py-3 text-sm text-gray-900 font-mono">${log.user_ip}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">${log.details}</td>
                `;

                tableBody.appendChild(row);
            });

            document.getElementById('logsCount').textContent = logs.length;
        }

        function filterLogs() {
            // Placeholder for filtering functionality
            console.log('Filtering logs...');
        }

        function refreshLogs() {
            loadSecurityLogs();
        }

        function exportLogs() {
            alert('Export functionality would be implemented here');
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const modals = ['passwordPolicyModal', 'sessionManagementModal', 'ipWhitelistModal', 'securityLogsModal'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (event.target === modal) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            });
        });

        // Close modals on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = ['passwordPolicyModal', 'sessionManagementModal', 'ipWhitelistModal', 'securityLogsModal'];
                modals.forEach(modalId => {
                    const modal = document.getElementById(modalId);
                    if (!modal.classList.contains('hidden')) {
                        modal.classList.add('hidden');
                        document.body.style.overflow = 'auto';
                    }
                });
            }
        });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

