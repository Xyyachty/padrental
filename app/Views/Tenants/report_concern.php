<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Concern - Vista Living</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'bright-snow': '#FFFFFF',
                        'ash-grey': '#B2BEB5',
                        'pear': '#D1E7DD',
                        'aqua': '#00FFFF',
                        'frozen-lake': '#E0F7FA',
                        'steel-blue': '#4682B4'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-frozen-lake via-white to-pear min-h-screen">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-steel-blue rounded-full flex items-center justify-center">
                        <i class="fas fa-building text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-steel-blue">Vista Living</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="<?= base_url('customer/mybookings') ?>" class="text-steel-blue hover:text-aqua">
                        <i class="fas fa-calendar-alt mr-2"></i>My Bookings
                    </a>
                    <a href="<?= base_url('customer/home') ?>" class="text-steel-blue hover:text-aqua">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            
            <!-- Header -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-3xl text-red-600"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-steel-blue">Report a Concern</h1>
                        <p class="text-ash-grey">Submit maintenance issues or complaints</p>
                    </div>
                </div>
            </div>

            <!-- Report Form -->
            <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
                <form id="concernForm" class="space-y-6">
                    <!-- Concern Type -->
                    <div>
                        <label class="block text-steel-blue font-semibold mb-2">
                            <i class="fas fa-tag mr-2"></i>Concern Type <span class="text-red-500">*</span>
                        </label>
                        <select required class="w-full px-4 py-3 border border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none">
                            <option value="">Select concern type...</option>
                            <option value="maintenance">Maintenance Issue</option>
                            <option value="electrical">Electrical Problem</option>
                            <option value="plumbing">Plumbing Issue</option>
                            <option value="noise">Noise Complaint</option>
                            <option value="cleanliness">Cleanliness Concern</option>
                            <option value="security">Security Issue</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Urgency Level -->
                    <div>
                        <label class="block text-steel-blue font-semibold mb-2">
                            <i class="fas fa-exclamation-circle mr-2"></i>Urgency Level <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-3 gap-4">
                            <label class="flex items-center justify-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-green-500 transition">
                                <input type="radio" name="urgency" value="low" required class="mr-2">
                                <span class="font-semibold">🟢 Low</span>
                            </label>
                            <label class="flex items-center justify-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-yellow-500 transition">
                                <input type="radio" name="urgency" value="medium" required class="mr-2">
                                <span class="font-semibold">🟡 Medium</span>
                            </label>
                            <label class="flex items-center justify-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-red-500 transition">
                                <input type="radio" name="urgency" value="high" required class="mr-2">
                                <span class="font-semibold">🔴 High</span>
                            </label>
                        </div>
                    </div>

                    <!-- Subject -->
                    <div>
                        <label class="block text-steel-blue font-semibold mb-2">
                            <i class="fas fa-heading mr-2"></i>Subject <span class="text-red-500">*</span>
                        </label>
                        <input type="text" required placeholder="Brief description of the issue" class="w-full px-4 py-3 border border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none">
                    </div>

                    <!-- Detailed Description -->
                    <div>
                        <label class="block text-steel-blue font-semibold mb-2">
                            <i class="fas fa-align-left mr-2"></i>Detailed Description <span class="text-red-500">*</span>
                        </label>
                        <textarea required rows="6" placeholder="Please provide detailed information about your concern..." class="w-full px-4 py-3 border border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none resize-none"></textarea>
                    </div>

                    <!-- Contact Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-steel-blue font-semibold mb-2">
                                <i class="fas fa-phone mr-2"></i>Contact Number <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" required placeholder="09XX XXX XXXX" class="w-full px-4 py-3 border border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-steel-blue font-semibold mb-2">
                                <i class="fas fa-envelope mr-2"></i>Email Address
                            </label>
                            <input type="email" placeholder="your.email@example.com" class="w-full px-4 py-3 border border-ash-grey rounded-lg focus:border-aqua focus:ring-2 focus:ring-aqua focus:outline-none">
                        </div>
                    </div>

                    <!-- Upload Photo (Optional) -->
                    <div>
                        <label class="block text-steel-blue font-semibold mb-2">
                            <i class="fas fa-camera mr-2"></i>Upload Photo (Optional)
                        </label>
                        <div class="border-2 border-dashed border-ash-grey rounded-lg p-6 text-center hover:border-aqua transition">
                            <i class="fas fa-cloud-upload-alt text-4xl text-ash-grey mb-2"></i>
                            <p class="text-ash-grey mb-2">Click to upload or drag and drop</p>
                            <input type="file" accept="image/*" class="hidden" id="photoUpload">
                            <label for="photoUpload" class="inline-block bg-steel-blue text-white px-6 py-2 rounded-lg cursor-pointer hover:bg-opacity-90 transition">
                                Choose File
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-4">
                        <a href="<?= base_url('customer/mybookings') ?>" class="flex-1 bg-gray-300 text-steel-blue py-4 px-6 rounded-lg font-bold hover:bg-gray-400 transition text-center">
                            <i class="fas fa-times mr-2"></i>Cancel
                        </a>
                        <button type="submit" class="flex-1 bg-gradient-to-r from-red-500 to-red-600 text-white py-4 px-6 rounded-lg font-bold hover:shadow-xl transition">
                            <i class="fas fa-paper-plane mr-2"></i>Submit Concern
                        </button>
                    </div>
                </form>
            </div>

            <!-- Information Box -->
            <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-6">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-600 text-2xl mr-4"></i>
                    <div>
                        <h3 class="font-bold text-blue-800 mb-2">Response Time</h3>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• <strong>High Urgency:</strong> Response within 2-4 hours</li>
                            <li>• <strong>Medium Urgency:</strong> Response within 24 hours</li>
                            <li>• <strong>Low Urgency:</strong> Response within 2-3 business days</li>
                            <li>• You will receive updates via email or SMS</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-steel-blue text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-2">Emergency? Contact us immediately!</p>
            <div class="flex justify-center space-x-6">
                <a href="tel:+639123456789" class="hover:text-aqua transition">
                    <i class="fas fa-phone mr-2"></i>+63 912 345 6789
                </a>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('concernForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for submitting your concern. We will respond to you soon!');
            // In production, this would submit to a backend endpoint
            this.reset();
        });
    </script>
</body>
</html>
