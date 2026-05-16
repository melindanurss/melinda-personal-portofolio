<?php

namespace App\Http\Controllers;

class PortofolioController extends Controller
{
    public function index()
    {
        return view('home');
    }
    
    public function downloadCV()
    {
        $file = public_path('cv/CV_Melinda_Nur_Sahira.pdf');
        
        if (file_exists($file)) {
            return response()->download($file);
        }
        
        // Create professional CV content
        $content = "╔═══════════════════════════════════════════════════╗\n";
        $content .= "║              MELINDA NUR SAHIRA                   ║\n";
        $content .= "║       Full Stack Developer & IoT Specialist      ║\n";
        $content .= "╚═══════════════════════════════════════════════════╝\n\n";
        
        $content .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        
        $content .= "📞 CONTACT INFORMATION\n";
        $content .= "───────────────────────\n";
        $content .= "📧 Email: melindanursahira13@gmail.com\n";
        $content .= "📱 Phone: +62 831-1447-2024\n";
        $content .= "📍 Location: Ponorogo, East Java, Indonesia\n\n";
        
        $content .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        
        $content .= "🎓 EDUCATION\n";
        $content .= "─────────────\n";
        $content .= "🏫 Universitas Muhammadiyah Ponorogo\n";
        $content .= "   Bachelor of Computer Engineering (2022-2026)\n";
        $content .= "   GPA: 3.54/4.00 | Magna Cum Laude\n\n";
        
        $content .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        
        $content .= "💼 TECHNICAL SKILLS\n";
        $content .= "────────────────────\n";
        $content .= "• Web Development: Laravel, PHP, MySQL, JavaScript\n";
        $content .= "• IoT Systems: Arduino, Raspberry Pi, Sensors\n";
        $content .= "• Mobile Development: Android, Java, Kotlin\n";
        $content .= "• Machine Learning: Python, TensorFlow, OpenCV\n";
        $content .= "• Design Tools: Figma, Adobe XD, Photoshop\n\n";
        
        $content .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        
        $content .= "🏆 PROFESSIONAL EXPERIENCE\n";
        $content .= "──────────────────────────\n";
        $content .= "💻 IT Web Developer\n";
        $content .= "   Rumah Sakit Paru Manguharjo Madiun\n";
        $content .= "   October 2025 - January 2026\n";
        $content .= "   » Developed hospital monitoring system with IoT\n";
        $content .= "   » Created real-time patient tracking platform\n\n";
        
        $content .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        
        $content .= "🚀 PROJECT HIGHLIGHTS\n";
        $content .= "──────────────────────\n";
        $content .= "• IoT Hospital Monitoring System\n";
        $content .= "• Melon Disease Classification AI\n";
        $content .= "• Educational Mobile Application\n";
        $content .= "• E-commerce Web Platform\n\n";
        
        $content .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
        
        $content .= "🌟 PERSONAL STATEMENT\n";
        $content .= "─────────────────────\n";
        $content .= "Passionate Computer Engineering student with expertise in\n";
        $content .= "full-stack development and IoT systems. Dedicated to creating\n";
        $content .= "innovative solutions that bridge technology and user experience.\n";
        $content .= "Always eager to learn new technologies and take on challenges.\n\n";
        
        $content .= "═══════════════════════════════════════════════════════\n";
        $content .= "     Thank you for considering my application! 🌸\n";
        $content .= "═══════════════════════════════════════════════════════\n";
        
        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="CV_Melinda_Nur_Sahira.txt"');
    }
}