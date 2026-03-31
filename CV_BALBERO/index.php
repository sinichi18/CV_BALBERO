<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ResumeForge • Professional CV Builder</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap');
        
        body {
            font-family: 'Inter', system_ui, sans-serif;
        }
        .heading-font {
            font-family: 'Playfair Display', sans-serif;
        }
        
        .cv-container {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            background: white;
        }
        
        .sidebar {
            background: #0f172a;
            color: #e2e8f0;
        }
        
        .form-input {
            transition: all 0.2s ease;
        }
        .form-input:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.15);
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold heading-font text-slate-900">ResumeForge</h1>
            <p class="text-slate-600 mt-2">Create a polished, professional resume in minutes</p>
        </div>

        <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $name       = htmlspecialchars($_POST['name'] ?? '');
            $title      = htmlspecialchars($_POST['title'] ?? '');
            $email      = htmlspecialchars($_POST['email'] ?? '');
            $phone      = htmlspecialchars($_POST['phone'] ?? '');
            $location   = htmlspecialchars($_POST['location'] ?? '');
            $linkedin   = htmlspecialchars($_POST['linkedin'] ?? '');
            $summary    = htmlspecialchars($_POST['summary'] ?? '');
            $experience = htmlspecialchars($_POST['experience'] ?? '');
            $education  = htmlspecialchars($_POST['education'] ?? '');
            $skills     = htmlspecialchars($_POST['skills'] ?? '');

            // Photo upload
            $photoPath = '';
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                $allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (in_array($_FILES['photo']['type'], $allowed)) {
                    $uploadDir = 'uploads/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                    $photoPath = $uploadDir . 'profile_' . time() . '.' . $ext;
                    move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);
                }
            }
        ?>

        <!-- Generated Professional CV -->
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-slate-800">Your Professional Resume</h2>
                <div>
                    <button onclick="window.print()" 
                            class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-3 rounded-xl font-medium flex items-center gap-2">
                        🖨️ Save as PDF
                    </button>
                    <a href="index.php" class="ml-4 text-slate-600 hover:text-slate-900">← Build Another</a>
                </div>
            </div>

            <div class="cv-container border border-slate-200 rounded-2xl overflow-hidden" style="max-width: 210mm; margin: 0 auto;">
                <div class="grid grid-cols-12 min-h-[297mm]">
                    <!-- Sidebar -->
                    <div class="sidebar col-span-4 p-8">
                        <?php if ($photoPath): ?>
                            <div class="w-40 h-40 mx-auto rounded-2xl overflow-hidden border-4 border-slate-300 shadow-inner">
                                <img src="<?= $photoPath ?>" alt="Profile" class="w-full h-full object-cover">
                            </div>
                        <?php endif; ?>

                        <div class="mt-10">
                            <h1 class="text-3xl font-bold text-white heading-font"><?= $name ?></h1>
                            <?php if ($title): ?><p class="text-sky-400 text-lg"><?= $title ?></p><?php endif; ?>
                        </div>

                        <div class="mt-12 space-y-6 text-sm">
                            <?php if ($email): ?>
                                <div>
                                    <p class="text-slate-400 text-xs tracking-widest">EMAIL</p>
                                    <a href="mailto:<?= $email ?>" class="text-slate-200 hover:text-white"><?= $email ?></a>
                                </div>
                            <?php endif; ?>
                            <?php if ($phone): ?>
                                <div>
                                    <p class="text-slate-400 text-xs tracking-widest">PHONE</p>
                                    <p class="text-slate-200"><?= $phone ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if ($location): ?>
                                <div>
                                    <p class="text-slate-400 text-xs tracking-widest">LOCATION</p>
                                    <p class="text-slate-200"><?= $location ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if ($linkedin): ?>
                                <div>
                                    <p class="text-slate-400 text-xs tracking-widest">LINKEDIN</p>
                                    <a href="<?= $linkedin ?>" target="_blank" class="text-slate-200 hover:text-white break-all"><?= $linkedin ?></a>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($skills): ?>
                        <div class="mt-12">
                            <p class="text-slate-400 text-xs tracking-widest mb-4">SKILLS</p>
                            <div class="flex flex-wrap gap-2">
                                <?php 
                                $skillList = array_filter(array_map('trim', explode(',', $skills)));
                                foreach ($skillList as $skill): 
                                ?>
                                    <span class="bg-slate-700 text-slate-300 text-xs px-4 py-1.5 rounded-full"><?= htmlspecialchars($skill) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Main Content -->
                    <div class="col-span-8 bg-white p-10">
                        <?php if ($summary): ?>
                        <div class="mb-10">
                            <h2 class="text-lg font-semibold text-slate-900 border-b border-slate-300 pb-2">Professional Summary</h2>
                            <p class="mt-4 text-slate-700 leading-relaxed"><?= nl2br($summary) ?></p>
                        </div>
                        <?php endif; ?>

                        <?php if ($experience): ?>
                        <div class="mb-10">
                            <h2 class="text-lg font-semibold text-slate-900 border-b border-slate-300 pb-2">Experience</h2>
                            <div class="mt-6 space-y-7 text-slate-700">
                                <?= nl2br($experience) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($education): ?>
                        <div>
                            <h2 class="text-lg font-semibold text-slate-900 border-b border-slate-300 pb-2">Education</h2>
                            <div class="mt-6 space-y-6 text-slate-700">
                                <?= nl2br($education) ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php } else { ?>

        <!-- Form -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">
            <div class="lg:col-span-3 bg-white rounded-3xl shadow-sm border border-slate-100 p-10">
                <h2 class="text-2xl font-semibold text-slate-900 mb-8">Enter Your Details</h2>
                
                <form method="POST" enctype="multipart/form-data" class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Full Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" required 
                                   class="form-input w-full px-5 py-4 border border-slate-300 rounded-2xl focus:outline-none text-slate-800"
                                   placeholder="Juan Dela Cruz">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Professional Title</label>
                            <input type="text" name="title" 
                                   class="form-input w-full px-5 py-4 border border-slate-300 rounded-2xl focus:outline-none text-slate-800"
                                   placeholder="Software Engineer">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" required 
                                   class="form-input w-full px-5 py-4 border border-slate-300 rounded-2xl focus:outline-none text-slate-800">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Phone</label>
                            <input type="tel" name="phone" 
                                   class="form-input w-full px-5 py-4 border border-slate-300 rounded-2xl focus:outline-none text-slate-800">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Location</label>
                            <input type="text" name="location" 
                                   class="form-input w-full px-5 py-4 border border-slate-300 rounded-2xl focus:outline-none text-slate-800"
                                   placeholder="Siaton, Negros Oriental">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">LinkedIn / Portfolio</label>
                            <input type="url" name="linkedin" 
                                   class="form-input w-full px-5 py-4 border border-slate-300 rounded-2xl focus:outline-none text-slate-800">
                        </div>
                    </div>

                    <!-- Photo -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Profile Photo (optional)</label>
                        <div class="border-2 border-dashed border-slate-300 rounded-3xl p-8 text-center hover:border-blue-400 transition-colors">
                            <input type="file" name="photo" id="photo" accept="image/*" class="hidden">
                            <label for="photo" class="cursor-pointer">
                                <span class="block text-4xl mb-3">📸</span>
                                <p class="font-medium text-slate-700">Click to upload or drag photo here</p>
                                <p class="text-xs text-slate-500 mt-1">JPG, PNG or WebP • Max 5MB</p>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Professional Summary</label>
                        <textarea name="summary" rows="4" 
                                  class="form-input w-full px-5 py-4 border border-slate-300 rounded-3xl focus:outline-none text-slate-800"
                                  placeholder="Results-driven software engineer with 4+ years of experience..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Work Experience <small class="text-slate-500">(one position per block)</small></label>
                        <textarea name="experience" rows="8" 
                                  class="form-input w-full px-5 py-4 border border-slate-300 rounded-3xl focus:outline-none text-slate-800"
                                  placeholder="Software Engineer&#10;ABC Tech • 2024 – Present&#10;• Built and maintained..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Education</label>
                        <textarea name="education" rows="5" 
                                  class="form-input w-full px-5 py-4 border border-slate-300 rounded-3xl focus:outline-none text-slate-800"
                                  placeholder="Bachelor of Science in Information Technology&#10;Negros Oriental State University • 2022 – 2026"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Skills <small class="text-slate-500">(comma separated)</small></label>
                        <textarea name="skills" rows="3" 
                                  class="form-input w-full px-5 py-4 border border-slate-300 rounded-3xl focus:outline-none text-slate-800"
                                  placeholder="PHP, Laravel, MySQL, JavaScript, React, Git, Tailwind CSS"></textarea>
                    </div>

                    <button type="submit" 
                            class="w-full bg-slate-900 hover:bg-black text-white font-semibold py-5 rounded-2xl text-lg transition-all">
                        Generate Professional Resume
                    </button>
                </form>
            </div>

            <!-- Side Info -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl p-8 sticky top-8 border border-slate-100">
                    <h3 class="font-semibold text-slate-900 mb-4">What makes this resume professional?</h3>
                    <ul class="space-y-4 text-sm text-slate-600">
                        <li class="flex gap-3"><span class="text-emerald-500">✓</span> Clean two-column layout</li>
                        <li class="flex gap-3"><span class="text-emerald-500">✓</span> ATS-friendly structure</li>
                        <li class="flex gap-3"><span class="text-emerald-500">✓</span> Elegant typography</li>
                        <li class="flex gap-3"><span class="text-emerald-500">✓</span> Print-ready design</li>
                        <li class="flex gap-3"><span class="text-emerald-500">✓</span> Modern sidebar style</li>
                    </ul>
                    <p class="text-xs text-slate-500 mt-10">Built with pure PHP using $_POST and $_FILES + Tailwind CSS for a premium look.</p>
                </div>
            </div>
        </div>

        <?php } ?>
    </div>

    <script>
        // Simple live preview for photo
        document.getElementById('photo')?.addEventListener('change', function(e) {
            if (e.target.files[0]) {
                console.log('Photo selected:', e.target.files[0].name);
            }
        });
    </script>
</body>
</html>