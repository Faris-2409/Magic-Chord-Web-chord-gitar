<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: beranda.php?login=required"); // arahkan ke halaman login kalau belum login
    exit();
}

?>

<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magic Chord - Belajar Chord Gitar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/_sdk/data_sdk.js"></script>
    <script src="/_sdk/element_sdk.js"></script>
    <style>
        body {
            box-sizing: border-box;
        }

        .chord-diagram {
            width: 100px;
            height: 120px;
            background: #f8f9fa;
            border: 2px solid #6b46c1;
            border-radius: 8px;
            position: relative;
            margin: 0 auto;
            overflow: hidden;
        }

        .fretboard {
            position: absolute;
            top: 15px;
            left: 15px;
            right: 15px;
            bottom: 15px;
        }

        .fret {
            position: absolute;
            left: 0;
            right: 0;
            height: 2px;
            background: #333;
        }

        .string {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 1px;
            background: #666;
        }

        .finger-position {
            position: absolute;
            width: 12px;
            height: 12px;
            background: #333;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
        }

        .chord-name {
            position: absolute;
            top: 2px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 10px;
            font-weight: bold;
            color: #333;
        }

        .open-string,
        .muted-string {
            position: absolute;
            top: -8px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            font-size: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            transform: translateX(-50%);
        }

        .open-string {
            background: white;
            border: 2px solid #333;
            color: #333;
        }

        .muted-string {
            background: #333;
            color: white;
        }

        .dark-mode {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 30%, #0f3460 70%, #1a1a2e 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            color: #e2e8f0;
        }

        .light-mode {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e1 100%);
            color: #1e293b;
        }

        .light-mode .lyrics-container {
            color: #1e293b;
        }

        .light-mode .lyric-text {
            color: #1e293b !important;
        }

        .light-mode .section-label {
            color: #6b46c1;
        }

        .light-mode .glass-effect {
            background: rgba(255, 255, 255, 0.8);
            color: #1e293b;
        }

        .light-mode input,
        .light-mode textarea {
            background: rgba(0, 0, 0, 0.1) !important;
            color: #1e293b !important;
            border-color: rgba(0, 0, 0, 0.2) !important;
        }

        .light-mode input::placeholder,
        .light-mode textarea::placeholder {
            color: rgba(30, 41, 59, 0.6) !important;
        }

        .light-mode #login-modal .glass-effect,
        .light-mode #register-modal .glass-effect {
            background: rgba(255, 255, 255, 0.95) !important;
            color: #1e293b !important;
            border: 1px solid rgba(0, 0, 0, 0.2) !important;
        }

        .light-mode #login-modal h3,
        .light-mode #register-modal h3 {
            color: #1e293b !important;
        }

        .light-mode #login-modal label,
        .light-mode #register-modal label {
            color: #1e293b !important;
        }

        .light-mode #login-modal input,
        .light-mode #register-modal input {
            background: rgba(0, 0, 0, 0.05) !important;
            color: #1e293b !important;
            border: 1px solid rgba(0, 0, 0, 0.3) !important;
        }

        .light-mode #login-modal input::placeholder,
        .light-mode #register-modal input::placeholder {
            color: rgba(30, 41, 59, 0.5) !important;
        }

        .light-mode #username-display {
            color: #1e293b !important;
        }

        .light-mode .chord-popup {
            background: rgba(255, 255, 255, 0.95) !important;
            color: #1e293b !important;
            border-color: #6b46c1 !important;
        }

        .light-mode .chord-popup .chord-name {
            color: #6b46c1 !important;
        }

        .light-mode .chord-popup .chord-info {
            color: #1e293b !important;
        }

        .light-mode #chord-info-modal {
            color: #1e293b !important;
        }

        .light-mode #chord-info-modal .glass-effect {
            background: rgba(255, 255, 255, 0.9) !important;
            color: #1e293b !important;
        }

        .light-mode #modal-chord-title {
            color: #6b46c1 !important;
        }

        .light-mode #modal-chord-name {
            color: #1e293b !important;
        }

        .light-mode #modal-chord-difficulty {
            color: #1e293b !important;
        }

        .light-mode #modal-chord-tips {
            color: #1e293b !important;
        }

        .light-mode .glass-effect h4 {
            color: #6b46c1 !important;
        }

        .light-mode .glass-effect .text-sm {
            color: #64748b !important;
        }

        .light-mode .glass-effect p {
            color: #1e293b !important;
        }

        .light-mode .fingering-item {
            background: rgba(0, 0, 0, 0.05) !important;
            border-left-color: #6b46c1 !important;
        }

        .light-mode .string-name {
            color: #6b46c1 !important;
        }

        .light-mode .finger-info {
            color: #1e293b !important;
        }

        .light-mode .finger-open {
            color: #059669 !important;
        }

        .light-mode .finger-muted {
            color: #dc2626 !important;
        }

        .light-mode .finger-pressed {
            color: #2563eb !important;
        }

        .glass-effect {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.3s ease;
        }

        .glass-effect:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .chord-button {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .chord-button:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 30px rgba(107, 70, 193, 0.25), 0 0 20px rgba(168, 85, 247, 0.1);
        }

        .chord-button:active {
            transform: translateY(-1px) scale(0.99);
            transition: transform 0.1s ease;
        }

        .floating-animation {
            animation: float 4s ease-in-out infinite;
        }

        .gentle-pulse {
            animation: gentlePulse 3s ease-in-out infinite;
        }

        .subtle-glow {
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.1);
            animation: subtleGlow 4s ease-in-out infinite;
        }

        .bounce-in {
            animation: bounceIn 0.6s ease-out;
        }

        .slide-in-left {
            animation: slideInLeft 0.8s ease-out;
        }

        .slide-in-right {
            animation: slideInRight 0.8s ease-out;
        }

        .fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }

        .shake {
            animation: shake 0.5s ease-in-out;
        }

        .glow {
            box-shadow: 0 0 20px rgba(107, 70, 193, 0.6);
            animation: glow 2s ease-in-out infinite alternate;
        }

        .typing-animation {
            overflow: hidden;
            border-right: 3px solid #a855f7;
            white-space: nowrap;
            animation: typing 3s steps(40, end), blink-caret 0.75s step-end infinite;
        }

        .fade-in-out {
            animation: fadeInOut 4s ease-in-out infinite;
        }

        .typing-text {
            display: inline-block;
            white-space: nowrap;
            overflow: hidden;
            animation: typeAndDelete 4s infinite;
            width: 0;
        }

        .typing-text-container {
            width: 100%;
            max-width: 300px;
            height: 20px;
            display: flex;
            align-items: center;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #a855f7;
            border-radius: 50%;
            pointer-events: none;
            animation: particle-float 2s ease-out forwards;
        }

        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(168, 85, 247, 0.3);
            transform: scale(0);
            animation: ripple-effect 0.6s linear;
            pointer-events: none;
        }

        .chord-strum {
            animation: strum 0.3s ease-out;
        }

        .success-flash {
            animation: successFlash 0.5s ease-out;
        }

        .error-shake {
            animation: errorShake 0.5s ease-out;
        }

        .progress-bar {
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #6b46c1, #a855f7, #c084fc);
            border-radius: 2px;
            transition: width 0.3s ease;
            position: relative;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 2s infinite;
        }

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            border-radius: 12px;
            color: white;
            font-weight: 500;
            z-index: 1000;
            transform: translateX(400px);
            transition: transform 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.9), rgba(22, 163, 74, 0.9));
        }

        .notification.error {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.9), rgba(220, 38, 38, 0.9));
        }

        .notification.info {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.9), rgba(37, 99, 235, 0.9));
        }

        .chord-practice-mode {
            background: linear-gradient(135deg, rgba(107, 70, 193, 0.2), rgba(168, 85, 247, 0.2));
            border: 2px solid #a855f7;
            animation: practiceGlow 2s ease-in-out infinite alternate;
        }

        .metronome-beat {
            animation: metronomeBeat 0.1s ease-out;
        }

        .chord-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .interactive-hover {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .interactive-hover:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .loading-dots {
            display: inline-flex;
            gap: 4px;
        }

        .loading-dots span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #a855f7;
            animation: loadingDots 1.4s ease-in-out infinite both;
        }

        .loading-dots span:nth-child(1) {
            animation-delay: -0.32s;
        }

        .loading-dots span:nth-child(2) {
            animation-delay: -0.16s;
        }

        .loading-dots span:nth-child(3) {
            animation-delay: 0s;
        }

        .loading-spinner {
            border: 3px solid rgba(107, 70, 193, 0.3);
            border-radius: 50%;
            border-top: 3px solid #6b46c1;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }

        .magic-sparkle {
            position: relative;
            overflow: visible;
        }

        .magic-sparkle::before,
        .magic-sparkle::after {
            content: '✨';
            position: absolute;
            font-size: 12px;
            animation: sparkle 3s ease-in-out infinite;
            pointer-events: none;
        }

        .magic-sparkle::before {
            top: -8px;
            right: -8px;
            animation-delay: 0s;
        }

        .magic-sparkle::after {
            bottom: -8px;
            left: -8px;
            animation-delay: 1.5s;
        }

        .magic-glow {
            box-shadow: 0 0 30px rgba(168, 85, 247, 0.6), 0 0 60px rgba(168, 85, 247, 0.4);
            animation: magicPulse 4s ease-in-out infinite;
        }

        .magic-stars {
            position: relative;
            overflow: visible;
        }

        .magic-stars::before {
            content: '⭐';
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 16px;
            animation: twinkle 2s ease-in-out infinite;
            pointer-events: none;
        }

        .magic-wand-trail {
            position: relative;
        }

        .magic-wand-trail::after {
            content: '✨ ⭐ ✨';
            position: absolute;
            top: 50%;
            left: 100%;
            transform: translateY(-50%);
            margin-left: 10px;
            font-size: 12px;
            opacity: 0;
            animation: wandTrail 2s ease-in-out infinite;
            pointer-events: none;
        }

        .enchanted-border {
            border: 2px solid transparent;
            background: linear-gradient(45deg, #6b46c1, #8b5cf6, #a855f7, #c084fc) border-box;
            background-clip: padding-box, border-box;
        }

        .mystical-bg {
            background: linear-gradient(135deg,
                    rgba(107, 70, 193, 0.1) 0%,
                    rgba(139, 92, 246, 0.1) 25%,
                    rgba(168, 85, 247, 0.1) 50%,
                    rgba(192, 132, 252, 0.1) 75%,
                    rgba(107, 70, 193, 0.1) 100%);
        }

        .floating-notes {
            position: relative;
            overflow: visible;
        }

        .floating-notes::before,
        .floating-notes::after {
            content: '♪';
            position: absolute;
            font-size: 14px;
            color: rgba(168, 85, 247, 0.6);
            animation: floatNotes 4s ease-in-out infinite;
            pointer-events: none;
        }

        .floating-notes::before {
            top: -20px;
            left: 20%;
            animation-delay: 0s;
        }

        .floating-notes::after {
            top: -25px;
            right: 20%;
            animation-delay: 2s;
        }

        /* Subtle Visual Effects */
        .breathing-glow {
            animation: breathingGlow 4s ease-in-out infinite;
        }

        .soft-parallax {
            transform: translateZ(0);
            transition: transform 0.1s ease-out;
        }

        .gentle-sway {
            animation: gentleSway 6s ease-in-out infinite;
        }

        .subtle-drift {
            animation: subtleDrift 8s ease-in-out infinite;
        }

        .soft-shadow-dance {
            animation: softShadowDance 5s ease-in-out infinite;
        }

        .whisper-scale {
            animation: whisperScale 3s ease-in-out infinite;
        }

        .delicate-rotate {
            animation: delicateRotate 12s linear infinite;
        }

        .gentle-blur-focus {
            animation: gentleBlurFocus 4s ease-in-out infinite;
        }

        .soft-color-shift {
            animation: softColorShift 6s ease-in-out infinite;
        }

        .subtle-border-flow {
            position: relative;
            overflow: hidden;
        }

        .subtle-border-flow::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(168, 85, 247, 0.1), transparent);
            animation: borderFlow 3s ease-in-out infinite;
            pointer-events: none;
        }

        .gentle-text-glow {
            text-shadow: 0 0 10px rgba(168, 85, 247, 0.3);
            animation: gentleTextGlow 4s ease-in-out infinite;
        }

        .soft-backdrop-shift {
            backdrop-filter: blur(8px);
            animation: softBackdropShift 5s ease-in-out infinite;
        }

        .whisper-opacity {
            animation: whisperOpacity 3s ease-in-out infinite;
        }

        .delicate-transform {
            animation: delicateTransform 7s ease-in-out infinite;
        }

        .subtle-gradient-shift {
            background: linear-gradient(45deg, rgba(107, 70, 193, 0.1), rgba(168, 85, 247, 0.1), rgba(192, 132, 252, 0.1));
            background-size: 200% 200%;
            animation: subtleGradientShift 8s ease-in-out infinite;
        }

        .soft-hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .soft-hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(168, 85, 247, 0.15);
        }

        .gentle-focus-ring {
            transition: all 0.2s ease;
        }

        .gentle-focus-ring:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(168, 85, 247, 0.3);
        }

        .soft-loading-dots {
            display: inline-flex;
            gap: 3px;
        }

        .soft-loading-dots span {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: rgba(168, 85, 247, 0.6);
            animation: softLoadingDots 1.2s ease-in-out infinite both;
        }

        .soft-loading-dots span:nth-child(1) {
            animation-delay: -0.24s;
        }

        .soft-loading-dots span:nth-child(2) {
            animation-delay: -0.12s;
        }

        .soft-loading-dots span:nth-child(3) {
            animation-delay: 0s;
        }

        .ambient-particles {
            position: relative;
            overflow: visible;
        }

        .ambient-particles::before,
        .ambient-particles::after {
            content: '';
            position: absolute;
            width: 2px;
            height: 2px;
            background: rgba(168, 85, 247, 0.4);
            border-radius: 50%;
            animation: ambientFloat 6s ease-in-out infinite;
            pointer-events: none;
        }

        .ambient-particles::before {
            top: 10%;
            left: 15%;
            animation-delay: 0s;
        }

        .ambient-particles::after {
            bottom: 15%;
            right: 20%;
            animation-delay: 3s;
        }

        .soft-text-reveal {
            position: relative;
            overflow: hidden;
        }

        .soft-text-reveal::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: softTextReveal 4s ease-in-out infinite;
            pointer-events: none;
        }

        .gentle-border-pulse {
            border: 1px solid rgba(168, 85, 247, 0.3);
            animation: gentleBorderPulse 3s ease-in-out infinite;
        }

        .whisper-background {
            background: rgba(255, 255, 255, 0.02);
            animation: whisperBackground 5s ease-in-out infinite;
        }

        /* Interactive Background Animations */
        .animated-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        .floating-music-note {
            position: absolute;
            font-size: 20px;
            color: rgba(168, 85, 247, 0.3);
            animation: floatUpAndFade 8s linear infinite;
            pointer-events: none;
        }

        .floating-chord-symbol {
            position: absolute;
            font-size: 16px;
            color: rgba(107, 70, 193, 0.4);
            animation: floatDiagonal 12s linear infinite;
            pointer-events: none;
        }

        .pulse-circle {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.1) 0%, transparent 70%);
            animation: pulseGrow 6s ease-in-out infinite;
            pointer-events: none;
        }



        /* Hover Interactive Effects */
        .interactive-glow:hover {
            box-shadow: 0 0 30px rgba(168, 85, 247, 0.6);
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        .interactive-bounce:hover {
            animation: gentleBounce 0.6s ease-in-out;
        }

        .interactive-rotate:hover {
            transform: rotate(5deg) scale(1.05);
            transition: transform 0.3s ease;
        }

        .interactive-slide:hover {
            transform: translateX(10px);
            transition: transform 0.3s ease;
        }

        /* Scroll-triggered animations */
        .scroll-fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .scroll-fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-slide-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.8s ease;
        }

        .scroll-slide-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .scroll-slide-right {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.8s ease;
        }

        .scroll-slide-right.visible {
            opacity: 1;
            transform: translateX(0);
        }



        /* Button press effects */
        .press-effect:active {
            transform: scale(0.95);
            transition: transform 0.1s ease;
        }

        /* Text reveal animation - disabled */

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        @keyframes gentlePulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.9;
            }

            50% {
                transform: scale(1.02);
                opacity: 1;
            }
        }

        @keyframes subtleGlow {

            0%,
            100% {
                box-shadow: 0 0 15px rgba(168, 85, 247, 0.1);
            }

            50% {
                box-shadow: 0 0 25px rgba(168, 85, 247, 0.2);
            }
        }

        @keyframes fadeInSoft {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounceIn {
            0% {
                transform: scale(0.3);
                opacity: 0;
            }

            50% {
                transform: scale(1.05);
            }

            70% {
                transform: scale(0.9);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes slideInLeft {
            0% {
                transform: translateX(-100px);
                opacity: 0;
            }

            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideInRight {
            0% {
                transform: translateX(100px);
                opacity: 0;
            }

            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
        }

        @keyframes glow {
            0% {
                box-shadow: 0 0 20px rgba(107, 70, 193, 0.6);
            }

            100% {
                box-shadow: 0 0 30px rgba(168, 85, 247, 0.8);
            }
        }

        @keyframes typing {
            from {
                width: 0;
            }

            to {
                width: 100%;
            }
        }

        @keyframes blink-caret {

            from,
            to {
                border-color: transparent;
            }

            50% {
                border-color: #a855f7;
            }
        }

        @keyframes particle-float {
            0% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }

            100% {
                transform: translateY(-100px) scale(0);
                opacity: 0;
            }
        }

        @keyframes ripple-effect {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        @keyframes strum {
            0% {
                transform: rotate(0deg);
            }

            25% {
                transform: rotate(-5deg);
            }

            75% {
                transform: rotate(5deg);
            }

            100% {
                transform: rotate(0deg);
            }
        }

        @keyframes successFlash {
            0% {
                background-color: rgba(34, 197, 94, 0.3);
            }

            50% {
                background-color: rgba(34, 197, 94, 0.6);
            }

            100% {
                background-color: transparent;
            }
        }

        @keyframes errorShake {

            0%,
            100% {
                transform: translateX(0);
                background-color: rgba(239, 68, 68, 0.3);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-3px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(3px);
            }
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        @keyframes practiceGlow {
            0% {
                box-shadow: 0 0 15px rgba(107, 70, 193, 0.5);
            }

            100% {
                box-shadow: 0 0 25px rgba(168, 85, 247, 0.8);
            }
        }

        @keyframes metronomeBeat {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes loadingDots {

            0%,
            80%,
            100% {
                transform: scale(0);
            }

            40% {
                transform: scale(1);
            }
        }

        @keyframes sparkle {

            0%,
            100% {
                opacity: 0;
                transform: scale(0) rotate(0deg);
            }

            50% {
                opacity: 1;
                transform: scale(1) rotate(180deg);
            }
        }

        @keyframes magicPulse {

            0%,
            100% {
                box-shadow: 0 0 30px rgba(168, 85, 247, 0.6), 0 0 60px rgba(168, 85, 247, 0.4);
                transform: scale(1);
            }

            50% {
                box-shadow: 0 0 40px rgba(168, 85, 247, 0.8), 0 0 80px rgba(168, 85, 247, 0.6);
                transform: scale(1.05);
            }
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: 0.3;
                transform: translateX(-50%) scale(0.8);
            }

            50% {
                opacity: 1;
                transform: translateX(-50%) scale(1.2);
            }
        }

        @keyframes wandTrail {
            0% {
                opacity: 0;
                transform: translateY(-50%) translateX(0);
            }

            30% {
                opacity: 1;
            }

            100% {
                opacity: 0;
                transform: translateY(-50%) translateX(30px);
            }
        }

        @keyframes enchantedGlow {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes mysticalShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            25% {
                background-position: 100% 0%;
            }

            50% {
                background-position: 100% 100%;
            }

            75% {
                background-position: 0% 100%;
            }
        }

        @keyframes floatNotes {

            0%,
            100% {
                opacity: 0;
                transform: translateY(0);
            }

            25% {
                opacity: 0.6;
                transform: translateY(-10px);
            }

            50% {
                opacity: 1;
                transform: translateY(-20px);
            }

            75% {
                opacity: 0.6;
                transform: translateY(-30px);
            }
        }

        @keyframes floatUpAndFade {
            0% {
                opacity: 0;
                transform: translateY(100vh) rotate(0deg);
            }

            10% {
                opacity: 0.6;
            }

            90% {
                opacity: 0.6;
            }

            100% {
                opacity: 0;
                transform: translateY(-100px) rotate(360deg);
            }
        }

        @keyframes floatDiagonal {
            0% {
                opacity: 0;
                transform: translate(-100px, 100vh) rotate(0deg);
            }

            10% {
                opacity: 0.4;
            }

            90% {
                opacity: 0.4;
            }

            100% {
                opacity: 0;
                transform: translate(100vw, -100px) rotate(180deg);
            }
        }

        @keyframes pulseGrow {

            0%,
            100% {
                transform: scale(0.5);
                opacity: 0.1;
            }

            50% {
                transform: scale(2);
                opacity: 0.3;
            }
        }



        @keyframes gentleBounce {

            0%,
            100% {
                transform: translateY(0);
            }

            25% {
                transform: translateY(-5px);
            }

            50% {
                transform: translateY(-10px);
            }

            75% {
                transform: translateY(-5px);
            }
        }



        @keyframes textRevealSweep {
            0% {
                transform: translateX(-100%);
            }

            50% {
                transform: translateX(0%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        @keyframes particleExplode {
            0% {
                opacity: 1;
                transform: translate(0, 0) scale(1);
            }

            100% {
                opacity: 0;
                transform: translate(var(--final-x, 0), var(--final-y, 0)) scale(0.3);
            }
        }

        @keyframes fadeInOut {

            0%,
            100% {
                opacity: 0;
            }

            50% {
                opacity: 1;
            }
        }

        @keyframes typeAndDelete {
            0% {
                width: 0;
            }

            25% {
                width: 100%;
            }

            75% {
                width: 100%;
            }

            100% {
                width: 0;
            }
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        /* Subtle Animation Keyframes */
        @keyframes breathingGlow {

            0%,
            100% {
                box-shadow: 0 0 5px rgba(168, 85, 247, 0.2);
                opacity: 0.9;
            }

            50% {
                box-shadow: 0 0 15px rgba(168, 85, 247, 0.4);
                opacity: 1;
            }
        }

        @keyframes gentleSway {

            0%,
            100% {
                transform: translateX(0) rotate(0deg);
            }

            25% {
                transform: translateX(1px) rotate(0.2deg);
            }

            50% {
                transform: translateX(0) rotate(0deg);
            }

            75% {
                transform: translateX(-1px) rotate(-0.2deg);
            }
        }

        @keyframes subtleDrift {

            0%,
            100% {
                transform: translate(0, 0);
            }

            25% {
                transform: translate(2px, -1px);
            }

            50% {
                transform: translate(0, -2px);
            }

            75% {
                transform: translate(-2px, -1px);
            }
        }

        @keyframes softShadowDance {

            0%,
            100% {
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            50% {
                box-shadow: 0 4px 16px rgba(168, 85, 247, 0.15);
            }
        }

        @keyframes whisperScale {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.005);
            }
        }

        @keyframes delicateRotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes gentleBlurFocus {

            0%,
            100% {
                filter: blur(0px);
            }

            50% {
                filter: blur(0.5px);
            }
        }

        @keyframes softColorShift {

            0%,
            100% {
                color: rgba(168, 85, 247, 0.8);
            }

            50% {
                color: rgba(192, 132, 252, 0.9);
            }
        }

        @keyframes borderFlow {
            0% {
                left: -100%;
            }

            50% {
                left: 0%;
            }

            100% {
                left: 100%;
            }
        }

        @keyframes gentleTextGlow {

            0%,
            100% {
                text-shadow: 0 0 5px rgba(168, 85, 247, 0.2);
            }

            50% {
                text-shadow: 0 0 10px rgba(168, 85, 247, 0.4);
            }
        }

        @keyframes softBackdropShift {

            0%,
            100% {
                backdrop-filter: blur(8px);
                background: rgba(255, 255, 255, 0.08);
            }

            50% {
                backdrop-filter: blur(12px);
                background: rgba(255, 255, 255, 0.12);
            }
        }

        @keyframes whisperOpacity {

            0%,
            100% {
                opacity: 0.7;
            }

            50% {
                opacity: 0.9;
            }
        }

        @keyframes delicateTransform {

            0%,
            100% {
                transform: translateY(0) scale(1);
            }

            25% {
                transform: translateY(-1px) scale(1.002);
            }

            50% {
                transform: translateY(0) scale(1.005);
            }

            75% {
                transform: translateY(1px) scale(1.002);
            }
        }

        @keyframes subtleGradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes softLoadingDots {

            0%,
            80%,
            100% {
                transform: scale(0.8);
                opacity: 0.5;
            }

            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes ambientFloat {

            0%,
            100% {
                transform: translateY(0) scale(0.8);
                opacity: 0.3;
            }

            50% {
                transform: translateY(-10px) scale(1);
                opacity: 0.6;
            }
        }

        @keyframes softTextReveal {
            0% {
                left: -100%;
            }

            50% {
                left: 0%;
            }

            100% {
                left: 100%;
            }
        }

        @keyframes gentleBorderPulse {

            0%,
            100% {
                border-color: rgba(168, 85, 247, 0.2);
            }

            50% {
                border-color: rgba(168, 85, 247, 0.4);
            }
        }

        @keyframes whisperBackground {

            0%,
            100% {
                background: rgba(255, 255, 255, 0.02);
            }

            50% {
                background: rgba(255, 255, 255, 0.05);
            }
        }

        .chord-highlight {
            background: rgba(107, 70, 193, 0.3);
            padding: 2px 4px;
            border-radius: 4px;
            font-weight: bold;
            color: #a855f7;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6b46c1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }

        .chord-popup {
            position: absolute;
            background: rgba(0, 0, 0, 0.95);
            border: 2px solid #6b46c1;
            border-radius: 12px;
            padding: 16px;
            z-index: 1000;
            min-width: 200px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            transform: translateX(-50%);
            display: none;
        }

        .chord-popup.show {
            display: block;
            animation: fadeInUp 0.3s ease-out;
        }

        .chord-popup-diagram {
            width: 120px;
            height: 140px;
            background: #f8f9fa;
            border: 2px solid #6b46c1;
            border-radius: 8px;
            position: relative;
            margin: 0 auto 12px;
            overflow: hidden;
        }

        .chord-popup .chord-name {
            font-size: 18px;
            font-weight: bold;
            color: #a855f7;
            text-align: center;
            margin-bottom: 8px;
        }

        .chord-popup .chord-info {
            text-align: center;
            color: #e2e8f0;
            font-size: 14px;
        }

        .chord-clickable {
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
            border-radius: 4px;
            padding: 2px 4px;
            margin: 0 2px;
            color: #a855f7;
            font-weight: bold;
            background: rgba(168, 85, 247, 0.2);
            border: 1px solid rgba(168, 85, 247, 0.3);
        }

        .chord-clickable:hover {
            background: rgba(107, 70, 193, 0.5);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(168, 85, 247, 0.3);
        }

        .search-result-item {
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }

        .search-result-item:hover {
            background: rgba(107, 70, 193, 0.3);
        }

        .search-result-title {
            font-weight: bold;
            color: #a855f7;
            font-size: 14px;
        }

        .search-result-subtitle {
            color: #e2e8f0;
            font-size: 12px;
            opacity: 0.8;
        }

        .search-section-title {
            font-size: 12px;
            font-weight: bold;
            color: #6b46c1;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            padding: 4px 8px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        .lyrics-container {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 12px;
            padding: 24px;
            font-family: 'Courier New', monospace;
            font-size: 16px;
            line-height: 1.8;
            color: #e2e8f0;
            position: relative;
            overflow: visible;
        }

        .lyrics-line {
            margin-bottom: 8px;
            min-height: 24px;
        }

        .lyric-text {
            color: #e2e8f0;
            font-size: 16px;
            line-height: 1.8;
            min-height: 24px;
        }

        .chord-section {
            margin-bottom: 20px;
        }

        .section-label {
            color: #a855f7;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(168, 85, 247, 0.3);
            padding-bottom: 4px;
        }

        .chord-diagram-large {
            width: 200px;
            height: 240px;
            background: #f8f9fa;
            border: 3px solid #6b46c1;
            border-radius: 12px;
            position: relative;
            margin: 0 auto;
            overflow: hidden;
        }

        .chord-diagram-large .fretboard {
            position: absolute;
            top: 25px;
            left: 25px;
            right: 25px;
            bottom: 25px;
        }

        .chord-diagram-large .fret {
            position: absolute;
            left: 0;
            right: 0;
            height: 3px;
            background: #333;
        }

        .chord-diagram-large .string {
            position: absolute;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #666;
        }

        .chord-diagram-large .finger-position {
            position: absolute;
            width: 20px;
            height: 20px;
            background: #333;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .chord-diagram-large .chord-name {
            position: absolute;
            top: 5px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }

        .chord-diagram-large .open-string,
        .chord-diagram-large .muted-string {
            position: absolute;
            top: -15px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            transform: translateX(-50%);
        }

        .chord-diagram-large .open-string {
            background: white;
            border: 3px solid #333;
            color: #333;
        }

        .chord-diagram-large .muted-string {
            background: #333;
            color: white;
        }

        .fingering-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 6px;
            border-left: 3px solid #6b46c1;
        }

        .string-name {
            font-weight: bold;
            color: #a855f7;
            min-width: 80px;
        }

        .finger-info {
            color: #e2e8f0;
            text-align: right;
        }

        .finger-open {
            color: #10b981;
        }

        .finger-muted {
            color: #ef4444;
        }

        .finger-pressed {
            color: #3b82f6;
        }
    </style>
    <style>
        @view-transition {
            navigation: auto;
        }
    </style>
</head>

<body class="h-full dark-mode transition-all duration-500"><!-- Animated Background -->
    <div class="animated-background" id="animated-bg"></div>
    <div class="min-h-full"><!-- Header -->
        <header class="glass-effect sticky top-0 z-50">
            <div class="max-width mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-3">
                        <div>
                            <h1 id="site-title"
                                class="text-3xl font-bold bg-gradient-to-r from-purple-400 via-pink-400 to-purple-600 bg-clip-text text-transparent subtle-glow cursor-pointer hover:scale-105 transition-all duration-500 floating-animation breathing-glow gentle-text-glow">
                                Magic Chord</h1>
                            <div class="typing-text-container">
                                <p id="tagline"
                                    class="text-sm typing-text floating-notes text-purple-300 soft-color-shift">Belajar
                                    Chord Gitar</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4"><!-- Search -->
                        <div class="relative"><input type="text" id="search-input" placeholder="Cari chord atau lagu..."
                                class="w-64 px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-purple-500 gentle-focus-ring soft-backdrop-shift gentle-border-pulse">
                            <button id="search-btn"
                                class="absolute right-2 top-2 text-white/60 hover:text-white gentle-sway"> 🎸 </button>
                            <!-- Search Results Dropdown -->
                            <div id="search-results"
                                class="absolute top-full left-0 right-0 mt-2 bg-black/90 backdrop-blur-sm border border-white/20 rounded-lg shadow-lg z-50 hidden max-h-80 overflow-y-auto">
                                <div id="chord-results" class="p-2"></div>
                                <div id="song-results" class="p-2 border-t border-white/20"></div>
                            </div>
                        </div><!-- Interactive Features -->
                        <div class="flex items-center space-x-2"><!-- Theme Toggle --> <button id="theme-toggle"
                                class="p-2 rounded-lg bg-white/10 hover:bg-white/20 transition-colors interactive-hover soft-hover-lift delicate-rotate whisper-scale">
                                <span id="theme-icon">🌟</span> </button>
                        </div><!-- Auth Buttons -->
                        <div id="auth-buttons" class="flex items-center space-x-3"><button id="login-btn"
                                class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors">
                                Login </button> <button id="register-btn"
                                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                                Register </button>
                        </div><!-- User Menu (hidden by default) -->
                        <div id="user-menu" class="hidden items-center space-x-3">
                            <div class="flex items-center space-x-2">
                                <div class="user-avatar" id="user-avatar">
                                    U
                                </div><span id="username-display" class="text-white"></span>
                            </div><button id="logout-btn"
                                class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-sm transition-colors">
                                Logout </button>
                        </div>
                    </div>
                </div>
            </div>
        </header><!-- Progress Bar -->
        <div id="progress-container" class="progress-bar hidden">
            <div id="progress-fill" class="progress-fill" style="width: 0%"></div>
        </div><!-- Notification Container -->
        <div id="notification-container"></div><!-- Particle Container -->
        <div id="particle-container"
            style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 999;">
        </div><!-- Main Content -->
        <main class="max-width mx-auto px-4 sm:px-6 lg:px-8 py-8"><!-- Song Lyrics & Chords Section (Login Required) -->
            <section id="lyrics-section" class="mb-12 hidden">
                <h2 class="text-3xl font-bold mb-6 text-center">Lirik &amp; Chord Lagu</h2><!-- Song Selection -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                    <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="wonderwall">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Wonderwall - Oasis</h3>
                        <p class="text-sm opacity-70 whisper-opacity">Em7 G D C</p>
                    </div>
                    <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="perfect">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Perfect - Ed Sheeran</h3>
                        <p class="text-sm opacity-70 whisper-opacity">G Em C D</p>
                    </div>
                    <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="someone-like-you">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Someone Like You - Adele</h3>
                        <p class="text-sm opacity-70 whisper-opacity">G D Em C</p>
                    </div>
                    <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="let-it-be">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Let It Be - The Beatles</h3>
                        <p class="text-sm opacity-70 whisper-opacity">C G Am F</p>
                    </div>
                    <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="hotel-california">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Hotel California - Eagles</h3>
                        <p class="text-sm opacity-70 whisper-opacity">Bm F# A E</p>
                    </div>
                    <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="Creep">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Creep - Radiohead</h3>
                        <p class="text-sm opacity-70 whisper-opacity">C E F Fm</p>
                    </div>
                    <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="33x">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">33x - Perunggu</h3>
                        <p class="text-sm opacity-70 whisper-opacity">C Cmaj7 F</p>
                    </div>
                      <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="Dan... ">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Dan.. - Sheila On 7</h3>
                        <p class="text-sm opacity-70 whisper-opacity">A C F Em Dm </p>
                    </div>
                      <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="Everything You Are">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Everything You Are - Hindia</h3>
                        <p class="text-sm opacity-70 whisper-opacity">C F Am G</p>
                    </div>
                      <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="Pupus">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Pupus - Dewa</h3>
                        <p class="text-sm opacity-70 whisper-opacity">G C D Gm</p>
                    </div>
                      <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="Rahasia Hati">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Rahasia Hati - Element</h3>
                        <p class="text-sm opacity-70 whisper-opacity">B E Em Am Cm </p>
                    </div>
                      <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="Disarankan Di Bandung">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Disarankan Di Bandung - Dongker & Jason Ranti</h3>
                        <p class="text-sm opacity-70 whisper-opacity">C E Am F</p>
                    </div>
                      <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="Cancer">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Cancer - My Chemical Romance</h3>
                        <p class="text-sm opacity-70 whisper-opacity">C G G/B</p>
                    </div>
                      <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="Sparks ">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Sparks - Coldplay</h3>
                        <p class="text-sm opacity-70 whisper-opacity">C Fmaj7 A</p>
                    </div>
                      <div class="song-card glass-effect p-4 rounded-lg cursor-pointer hover:bg-white/10 transition-colors soft-hover-lift subtle-drift whisper-background"
                        data-song="Married With Children">
                        <h3 class="font-semibold text-lg mb-2 gentle-text-glow">Married With Children - Oasis</h3>
                        <p class="text-sm opacity-70 whisper-opacity">E G# C#m A C B B7</p>
                    </div>
                </div><!-- Song Content Display -->
                <div class="glass-effect p-6 rounded-lg soft-backdrop-shift subtle-gradient-shift">
                    <div id="song-header" class="mb-6 text-center hidden">
                        <h3 id="song-title" class="text-2xl font-bold mb-2 gentle-text-glow"></h3>
                        <p id="song-artist" class="text-lg opacity-80 whisper-opacity"></p>
                        <div class="flex justify-center space-x-4 mt-4"><button id="transpose-down"
                                class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded text-sm soft-hover-lift breathing-glow">♭</button>
                            <span id="current-key"
                                class="px-3 py-1 bg-gray-600 text-white rounded text-sm gentle-border-pulse">Key:
                                C</span> <button id="transpose-up"
                                class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded text-sm soft-hover-lift breathing-glow">♯</button>
                        </div>
                    </div>
                    <div id="song-content" class="lyrics-container whisper-background">
                        <p class="text-center text-white/60 whisper-opacity">Pilih lagu di atas untuk melihat lirik dan
                            chord</p>
                    </div><!-- Chord Popup -->
                    <div id="chord-popup" class="chord-popup">
                        <div class="chord-name" id="popup-chord-name"></div>
                        <div class="chord-popup-diagram" id="popup-chord-diagram"></div>
                        <div class="chord-info" id="popup-chord-info"></div>
                    </div>
                </div>
            </section><!-- Popular Chords Section -->
            <section class="mb-12 scroll-fade-in">
                <h2 id="popular-title" class="text-3xl font-bold mb-6 text-center slide-in-left">Chord Populer</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <div class="chord-card glass-effect p-4 rounded-lg text-center chord-button cursor-pointer gentle-pulse subtle-glow soft-hover-lift subtle-border-flow ambient-particles"
                        data-chord="C" style="animation-delay: 0.1s;">
                        <div class="chord-diagram mb-3 floating-animation whisper-scale" id="chord-C"
                            style="animation-delay: 0.5s;"></div>
                        <h3 class="font-semibold text-lg soft-text-reveal">C Major</h3>
                        <p class="text-sm opacity-70 whisper-opacity">Mudah untuk pemula</p>
                    </div>
                    <div class="chord-card glass-effect p-4 rounded-lg text-center chord-button cursor-pointer gentle-pulse subtle-glow soft-hover-lift subtle-border-flow ambient-particles"
                        data-chord="G" style="animation-delay: 0.2s;">
                        <div class="chord-diagram mb-3 floating-animation whisper-scale" id="chord-G"
                            style="animation-delay: 0.7s;"></div>
                        <h3 class="font-semibold text-lg soft-text-reveal">G Major</h3>
                        <p class="text-sm opacity-70 whisper-opacity">Chord dasar</p>
                    </div>
                    <div class="chord-card glass-effect p-4 rounded-lg text-center chord-button cursor-pointer gentle-pulse subtle-glow soft-hover-lift subtle-border-flow ambient-particles"
                        data-chord="Am" style="animation-delay: 0.3s;">
                        <div class="chord-diagram mb-3 floating-animation whisper-scale" id="chord-Am"
                            style="animation-delay: 0.9s;"></div>
                        <h3 class="font-semibold text-lg soft-text-reveal">A Minor</h3>
                        <p class="text-sm opacity-70 whisper-opacity">Sering digunakan</p>
                    </div>
                    <div class="chord-card glass-effect p-4 rounded-lg text-center chord-button cursor-pointer gentle-pulse subtle-glow soft-hover-lift subtle-border-flow ambient-particles"
                        data-chord="F" style="animation-delay: 0.4s;">
                        <div class="chord-diagram mb-3 floating-animation whisper-scale" id="chord-F"
                            style="animation-delay: 1.1s;"></div>
                        <h3 class="font-semibold text-lg soft-text-reveal">F Major</h3>
                        <p class="text-sm opacity-70 whisper-opacity">Chord barre</p>
                    </div>
                    <div class="chord-card glass-effect p-4 rounded-lg text-center chord-button cursor-pointer gentle-pulse subtle-glow soft-hover-lift subtle-border-flow ambient-particles"
                        data-chord="D" style="animation-delay: 0.5s;">
                        <div class="chord-diagram mb-3 floating-animation whisper-scale" id="chord-D"
                            style="animation-delay: 1.3s;"></div>
                        <h3 class="font-semibold text-lg soft-text-reveal">D Major</h3>
                        <p class="text-sm opacity-70 whisper-opacity">Populer</p>
                    </div>
                    <div class="chord-card glass-effect p-4 rounded-lg text-center chord-button cursor-pointer gentle-pulse subtle-glow soft-hover-lift subtle-border-flow ambient-particles"
                        data-chord="Em" style="animation-delay: 0.6s;">
                        <div class="chord-diagram mb-3 floating-animation whisper-scale" id="chord-Em"
                            style="animation-delay: 1.5s;"></div>
                        <h3 class="font-semibold text-lg soft-text-reveal">E Minor</h3>
                        <p class="text-sm opacity-70 whisper-opacity">Mudah dipelajari</p>
                    </div>
                </div>
            </section><!-- Alphabet Section -->
            <section class="mb-12 scroll-slide-left">
                <h2 id="alphabet-title" class="text-3xl font-bold mb-6 text-center">Chord Berdasarkan Abjad</h2>
                <div class="flex flex-wrap justify-center gap-3 mb-6"><button
                        class="alphabet-btn px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 soft-hover-lift gentle-sway breathing-glow"
                        data-note="A">A</button> <button
                        class="alphabet-btn px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 soft-hover-lift gentle-sway breathing-glow"
                        data-note="B">B</button> <button
                        class="alphabet-btn px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 soft-hover-lift gentle-sway breathing-glow"
                        data-note="C">C</button> <button
                        class="alphabet-btn px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 soft-hover-lift gentle-sway breathing-glow"
                        data-note="D">D</button> <button
                        class="alphabet-btn px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 soft-hover-lift gentle-sway breathing-glow"
                        data-note="E">E</button> <button
                        class="alphabet-btn px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 soft-hover-lift gentle-sway breathing-glow"
                        data-note="F">F</button> <button
                        class="alphabet-btn px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 soft-hover-lift gentle-sway breathing-glow"
                        data-note="G">G</button>
                </div>
                <div id="alphabet-chords" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
            </section><!-- Chord Types Section -->
            <section class="mb-12 scroll-slide-right">
                <h2 id="type-title" class="text-3xl font-bold mb-6 text-center">Jenis Chord</h2>
                <div class="flex flex-wrap justify-center gap-3 mb-6"><button
                        class="type-btn px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 hover:rotate-1"
                        data-type="major">Major</button> <button
                        class="type-btn px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 hover:-rotate-1"
                        data-type="minor">Minor</button> <button
                        class="type-btn px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 hover:rotate-1"
                        data-type="7th">7th</button> <button
                        class="type-btn px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 hover:-rotate-1"
                        data-type="sus">Sus</button> <button
                        class="type-btn px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-all duration-300 hover:shadow-lg hover:scale-105 hover:rotate-1"
                        data-type="dim">Diminished</button>
                </div>
                <div id="type-chords" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
            </section><!-- Comments Section -->
            <section class="mb-12">
                <h2 class="text-3xl font-bold mb-6 text-center">Komentar Pengguna</h2>
                <!-- Comment Form (Login Required) -->
                <div id="comment-form" class="glass-effect p-6 rounded-lg mb-6 hidden">
                    <form id="add-comment-form">
                        <div class="mb-4"><label for="comment-text" class="block text-sm font-medium mb-2">Tulis
                                komentar Anda:</label> <textarea id="comment-text" rows="3"
                                class="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                placeholder="Bagikan pengalaman belajar chord Anda..." required></textarea>
                        </div><button type="submit" id="submit-comment-btn"
                            class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors flex items-center space-x-2">
                            <span>Kirim Komentar</span>
                            <div id="comment-loading" class="loading-spinner hidden"></div>
                        </button>
                    </form>
                </div><!-- Login Prompt -->
                <div id="login-prompt" class="glass-effect p-6 rounded-lg mb-6 text-center">
                    <p class="mb-4">Login untuk memberikan komentar dan mengakses fitur lirik lagu</p><button
                        id="login-prompt-btn"
                        class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors">
                        Login Sekarang </button>
                </div><!-- Comments List -->
                <div id="comments-list" class="space-y-4"></div>
            </section>
        </main><!-- Login Modal -->
        <form id="login-form" action="login.php" method="POST">

        <div id="login-modal"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center">
            <div class="glass-effect p-8 rounded-lg max-w-md w-full mx-4">
                <h3 class="text-2xl font-bold mb-6 text-center">Login ke Magic Chord</h3>
                <form id="login-form">
                    <div class="mb-4"><label for="login-email" class="block text-sm font-medium mb-2">Email:</label>
                        <input type="email" id="login-email" required
                            class="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="Masukkan email">
                    </div>
                    <div class="mb-6"><label for="login-password"
                            class="block text-sm font-medium mb-2">Password:</label> <input type="password"
                            id="login-password" required
                            class="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-purple-500"
                            placeholder="Masukkan password">
                    </div>
                    <div class="flex space-x-3"><button type="submit" id="login-submit-btn"
                            class="flex-1 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors flex items-center justify-center space-x-2">
                            <span>Login</span>
                            <div id="login-loading" class="loading-spinner hidden"></div>
                        </button> <button type="button" id="cancel-login"
                            class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                            Batal </button>
                    </div>
                </form>
            </div>
        </div><!-- Register Modal -->
        
       <div id="register-modal"
    class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center">

    <div class="glass-effect p-8 rounded-lg max-w-md w-full mx-4">
        <h3 class="text-2xl font-bold mb-6 text-center">Daftar ke Magic Chord</h3>

        <!-- FORM DIMULAI DI SINI -->
        <form id="register-form">
            <div class="mb-4">
                <label for="register-username" class="block text-sm font-medium mb-2">Username:</label>
                <input type="text" id="register-username" required
                    class="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-purple-500" name="username"
                    placeholder="Masukkan username">
            </div>
            <div class="mb-4">
                <label for="register-email" class="block text-sm font-medium mb-2">Email:</label>
                <input type="email" id="register-email" required
                    class="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-purple-500" name="email"
                    placeholder="Masukkan email">
            </div>

            <div class="mb-6">
                <label for="register-password" class="block text-sm font-medium mb-2">Password:</label>
                <input type="password" id="register-password" required minlength="6"
                    class="w-full px-4 py-2 rounded-lg bg-white/10 border border-white/20 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-purple-500" name="password"
                    placeholder="Minimal 6 karakter">
            </div>

            <div class="flex items-center justify-between space-x-2">
                <button type="submit"
                    class="flex-1 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg transition-colors">
                    Register
                </button>
                <button type="button" id="cancel-register"
                    class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg transition-colors">
                    Batal
                </button>
            </div>

            <div id="register-loading" class="loading-spinner hidden mt-4"></div>
        </form>
        <!-- FORM DITUTUP DI SINI -->
    </div>
</div>

            </div>
        </div><!-- Chord Info Modal -->
        <div id="chord-info-modal"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center">
            <div class="glass-effect p-8 rounded-lg max-w-lg w-full mx-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h3 id="modal-chord-title" class="text-3xl font-bold text-purple-300"></h3><button
                        id="close-chord-modal" class="text-white/60 hover:text-white text-2xl font-bold">×</button>
                </div><!-- Chord Diagram -->
                <div class="flex justify-center mb-6">
                    <div id="modal-chord-diagram" class="chord-diagram-large"></div>
                </div><!-- Chord Information -->
                <div class="space-y-6"><!-- Basic Info -->
                    <div class="glass-effect p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-purple-300 mb-3">Informasi Dasar</h4>
                        <div class="grid grid-cols-2 gap-4">
                            <div><span class="text-sm text-white/60">Nama Chord:</span>
                                <p id="modal-chord-name" class="font-semibold text-white"></p>
                            </div>
                            <div><span class="text-sm text-white/60">Tingkat Kesulitan:</span>
                                <p id="modal-chord-difficulty" class="font-semibold text-white"></p>
                            </div>
                        </div>
                    </div><!-- Fingering Details -->
                    <div class="glass-effect p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-purple-300 mb-3">Posisi Jari Detail</h4>
                        <div id="modal-fingering-details" class="space-y-2 text-sm"></div>
                    </div><!-- Tips -->
                    <div class="glass-effect p-4 rounded-lg">
                        <h4 class="text-lg font-semibold text-purple-300 mb-3">Tips &amp; Saran</h4>
                        <p id="modal-chord-tips" class="text-white/90 italic"></p>
                    </div><!-- Alternative Positions (if available) -->
                    <div id="modal-alternatives" class="glass-effect p-4 rounded-lg hidden">
                        <h4 class="text-lg font-semibold text-purple-300 mb-3">Posisi Alternatif</h4>
                        <p class="text-white/90 text-sm">Chord ini juga bisa dimainkan di posisi fret yang berbeda untuk
                            variasi suara.</p>
                    </div>
                </div><!-- Close Button -->
                <div class="mt-6 text-center"><button id="close-chord-modal-btn"
                        class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors">
                        Tutup </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Configuration
        const defaultConfig = {
            site_title: "Magic Chord",
            tagline: "Do Your magic  ",
            popular_title: "Chord Populer",
            alphabet_title: "Chord Berdasarkan Abjad",
            type_title: "Jenis Chord",
            primary_color: "#6b46c1",
            secondary_color: "#4c1d95",
            background_color: "#1a1a2e"
        };

        // Global state
        let currentUser = null;
        let isDarkMode = true;
        let comments = [];
        let users = [];
        let currentSong = null;


        // Chord data with accurate fingering
        const chordData = {
            'C': { name: 'C Major', difficulty: 'Mudah untuk pemula', frets: [-1, 3, 2, 0, 1, 0], fingers: [null, 3, 2, null, 1, null] },
            'G': { name: 'G Major', difficulty: 'Chord dasar', frets: [3, 2, 0, 0, 3, 3], fingers: [3, 2, null, null, 4, 4] },
            'Am': { name: 'A Minor', difficulty: 'Sering digunakan', frets: [0, 0, 2, 2, 1, 0], fingers: [null, null, 2, 3, 1, null] },
            'F': { name: 'F Major', difficulty: 'Chord barre', frets: [1, 3, 3, 2, 1, 1], fingers: [1, 3, 4, 2, 1, 1] },
            'D': { name: 'D Major', difficulty: 'Populer', frets: [-1, 0, 0, 2, 3, 2], fingers: [null, null, null, 1, 3, 2] },
            'Em': { name: 'E Minor', difficulty: 'Mudah dipelajari', frets: [0, 2, 2, 0, 0, 0], fingers: [null, 2, 3, null, null, null] },
            'A': { name: 'A Major', difficulty: 'Chord dasar', frets: [0, 0, 2, 2, 2, 0], fingers: [null, null, 1, 2, 3, null] },
            'E': { name: 'E Major', difficulty: 'Mudah', frets: [0, 2, 2, 1, 0, 0], fingers: [null, 2, 3, 1, null, null] },
            'Dm': { name: 'D Minor', difficulty: 'Mudah', frets: [-1, 0, 0, 2, 3, 1], fingers: [null, null, null, 2, 3, 1] },
            'B': { name: 'B Major', difficulty: 'Chord barre', frets: [2, 2, 4, 4, 4, 2], fingers: [1, 1, 2, 3, 4, 1] },
            'Bm': { name: 'B Minor', difficulty: 'Sedang', frets: [2, 2, 4, 4, 3, 2], fingers: [1, 1, 3, 4, 2, 1] },
            'Gm': { name: 'G Minor', difficulty: 'Sedang', frets: [3, 5, 5, 3, 3, 3], fingers: [1, 3, 4, 1, 1, 1] },
            'Em7': { name: 'E Minor 7', difficulty: 'Mudah', frets: [0, 2, 0, 0, 0, 0], fingers: [null, 2, null, null, null, null] },
            'F#': { name: 'F# Major', difficulty: 'Sulit', frets: [2, 4, 4, 3, 2, 2], fingers: [1, 3, 4, 2, 1, 1] },
            'E7': { name: 'E7', difficulty: 'Mudah', frets: [0, 2, 0, 1, 0, 0], fingers: [null, 2, null, 1, null, null] },
            // 7th Chords
            'C7': { name: 'C7', difficulty: 'Sedang', frets: [0, 3, 2, 3, 1, 0], fingers: [null, 3, 2, 4, 1, null] },
            'G7': { name: 'G7', difficulty: 'Sedang', frets: [3, 2, 0, 0, 0, 1], fingers: [3, 2, null, null, null, 1] },
            'D7': { name: 'D7', difficulty: 'Sedang', frets: [-1, 0, 0, 2, 1, 2], fingers: [null, null, null, 3, 1, 2] },
            'A7': { name: 'A7', difficulty: 'Sedang', frets: [0, 0, 2, 0, 2, 0], fingers: [null, null, 2, null, 3, null] },
            'F7': { name: 'F7', difficulty: 'Sulit', frets: [1, 3, 1, 2, 1, 1], fingers: [1, 3, 1, 2, 1, 1] },
            'B7': { name: 'B7', difficulty: 'Sedang', frets: [-1, 2, 1, 2, 0, 2], fingers: [null, 2, 1, 3, null, 4] },
            'Am7': { name: 'A Minor 7', difficulty: 'Mudah', frets: [0, 0, 2, 0, 1, 0], fingers: [null, null, 2, null, 1, null] },
            'Dm7': { name: 'D Minor 7', difficulty: 'Mudah', frets: [-1, 0, 0, 2, 1, 1], fingers: [null, null, null, 2, 1, 1] },
            // Sus Chords
            'Csus2': { name: 'C sus2', difficulty: 'Sedang', frets: [-1, 3, 0, 0, 1, 0], fingers: [null, 3, null, null, 1, null] },
            'Csus4': { name: 'C sus4', difficulty: 'Sedang', frets: [-1, 3, 3, 0, 1, 1], fingers: [null, 3, 4, null, 1, 2] },
            'Dsus2': { name: 'D sus2', difficulty: 'Sedang', frets: [-1, 0, 0, 2, 3, 0], fingers: [null, null, null, 1, 2, null] },
            'Dsus4': { name: 'D sus4', difficulty: 'Sedang', frets: [-1, 0, 0, 2, 3, 3], fingers: [null, null, null, 1, 2, 3] },
            'Gsus2': { name: 'G sus2', difficulty: 'Sedang', frets: [3, 0, 0, 0, 3, 3], fingers: [2, null, null, null, 3, 4] },
            'Gsus4': { name: 'G sus4', difficulty: 'Sedang', frets: [3, 3, 0, 0, 3, 3], fingers: [2, 3, null, null, 4, 4] },
            'Asus2': { name: 'A sus2', difficulty: 'Mudah', frets: [0, 0, 2, 2, 0, 0], fingers: [null, null, 1, 2, null, null] },
            'Asus4': { name: 'A sus4', difficulty: 'Mudah', frets: [0, 0, 2, 2, 3, 0], fingers: [null, null, 1, 2, 3, null] },
            'Esus2': { name: 'E sus2', difficulty: 'Mudah', frets: [0, 2, 2, 4, 0, 0], fingers: [null, 1, 2, 4, null, null] },
            'Esus4': { name: 'E sus4', difficulty: 'Mudah', frets: [0, 2, 2, 2, 0, 0], fingers: [null, 1, 2, 3, null, null] },
            // Diminished Chords
            'Cdim': { name: 'C dim', difficulty: 'Sulit', frets: [-1, 3, 4, 2, 4, 2], fingers: [null, 2, 4, 1, 3, 1] },
            'Ddim': { name: 'D dim', difficulty: 'Sulit', frets: [-1, 0, 0, 1, 0, 1], fingers: [null, null, null, 1, null, 2] },
            'Edim': { name: 'E dim', difficulty: 'Sulit', frets: [0, 1, 2, 0, 2, 0], fingers: [null, 1, 3, null, 2, null] },
            'Fdim': { name: 'F dim', difficulty: 'Sulit', frets: [1, 2, 3, 1, 3, 1], fingers: [1, 2, 4, 1, 3, 1] },
            'Gdim': { name: 'G dim', difficulty: 'Sulit', frets: [3, 4, 5, 3, 5, 3], fingers: [1, 2, 4, 1, 3, 1] },
            'Adim': { name: 'A dim', difficulty: 'Sulit', frets: [0, 0, 1, 2, 1, 2], fingers: [null, null, 1, 3, 2, 4] },
            'Bdim': { name: 'B dim', difficulty: 'Sulit', frets: [-1, 2, 3, 1, 3, 1], fingers: [null, 2, 4, 1, 3, 1] }
        };
        

        // Song lyrics with chords
        const songData = {
            'wonderwall': {
                title: 'Wonderwall',
                artist: 'Oasis',
                key: 'Em',
                sections: [
                    {
                        label: 'Verse 1',
                        lines: [
                            'To[Em7]day is gonna be the day that they\'re gonna throw it back to [G]you',
                            'By [D]now you should\'ve somehow real[C]ized what you gotta [Em7]do',
                            'I don\'t believe that [G]anybody [D]feels the way I [C]do about you [Em7]now'
                        ]
                    },
                    {
                        label: 'Verse 2',
                        lines: [
                            'Back[C]beat, the [D]word is on the [Em7]street that fire in your heart is [G]out',
                            'I\'m [C]sure you\'ve [D]heard it all be[Em7]fore, but you never really had a [G]doubt',
                            'I don\'t believe that [C]anybody [D]feels the way I [Em7]do about you [G]now'
                        ]
                    },
                    {
                        label: 'Pre-Chorus',
                        lines: [
                            'And [C]all the roads we [D]have to walk are [Em7]winding',
                            'And [C]all the lights that [D]lead us there are [Em7]blinding',
                            '[C]There are many [D]things that I would [G]like to say to [Em7]you',
                            'But I don\'t know [A]how'
                        ]
                    },
                    {
                        label: 'Chorus',
                        lines: [
                            'Because [C]maybe [Em7] [G]',
                            'You\'re gonna be the one that [Em7]saves me [C] [Em7] [G] [Em7]',
                            'And after [C]all [Em7] [G]',
                            'You\'re my wonder[Em7]wall [C] [Em7] [G] [Em7]'
                        ]
                    }
                ]
            },
            'perfect': {
                title: 'Perfect',
                artist: 'Ed Sheeran',
                key: 'G',
                sections: [
                    {
                        label: 'Verse 1',
                        lines: [
                            'I found a [G]love for [Em]me',
                            '[C]Darling, just [D]dive right [G]in and follow my [Em]lead',
                            'Well, I found a [C]girl, beauti[D]ful and [G]sweet',
                            'Oh, I never [Em]knew you were the [C]someone waiting for [D]me'
                        ]
                    },
                    {
                        label: 'Pre-Chorus',
                        lines: [
                            '\'Cause we were just kids when we [G]fell in [Em]love',
                            'Not knowing [C]what it [D]was',
                            'I will not [G]give you [D]up this [Em]time [D] [C]',
                            'But darling, just [G]kiss me [Em]slow',
                            'Your heart is [C]all I [D]own',
                            'And in your [G]eyes you\'re [D]holding [G]mine'
                        ]
                    },
                    {
                        label: 'Chorus',
                        lines: [
                            'Baby, [Em]I\'m [C]dancing in the [G]dark [D]',
                            'With [Em]you between my [C]arms [G] [D]',
                            'Bare[Em]foot on the [C]grass',
                            'Listening to our [G]favorite [D]song',
                            'When you [Em]said you looked a [C]mess',
                            'I whispered [G]underneath my [D]breath',
                            'But you [Em]heard it, darling, [C]you look [G]perfect to[D]night [G]'
                        ]
                    }
                ]
            },
            'someone-like-you': {
                title: 'Someone Like You',
                artist: 'Adele',
                key: 'G',
                sections: [
                    {
                        label: 'Verse',
                        lines: [
                            'I heard that you\'re [G]settled [D]down',
                            'That you [Em]found a girl and you\'re [C]married now',
                            'I heard that your [G]dreams came [D]true',
                            'Guess she [Em]gave you things I didn\'t [C]give to you'
                        ]
                    },
                    {
                        label: 'Chorus',
                        lines: [
                            'Never mind, I\'ll [G]find someone like [D]you [Em] [C]',
                            'I wish [G]nothing but the [D]best for [Em]you [C]too',
                            'Don\'t for[G]get me, I [D]beg, I re[Em]member you [C]said',
                            'Sometimes it [G]lasts in love, but [D]sometimes it hurts in[Em]stead [C]'
                        ]
                    }
                ]
            },
            'let-it-be': {
                title: 'Let It Be',
                artist: 'The Beatles',
                key: 'C',
                sections: [
                    {
                        label: 'Verse',
                        lines: [
                            'When I find myself in [C]times of [G]trouble',
                            'Mother Mary [Am]comes to [F]me',
                            'Speaking words of [C]wisdom, let it [G]be [F] [C]'
                        ]
                    },
                    {
                        label: 'Chorus',
                        lines: [
                            'Let it [Am]be, let it [G]be, let it [F]be, let it [C]be [G]',
                            'Whisper words of [C]wisdom, let it [G]be [F] [C]'
                        ]
                    }
                ]
            },
            'hotel-california': {
                title: 'Hotel California',
                artist: 'Eagles',
                key: 'Bm',
                sections: [
                    {
                        label: 'Verse',
                        lines: [
                            'On a dark desert [Bm]highway, cool wind in my [F#]hair',
                            'Warm smell of co[A]litas, rising up through the [E]air',
                            'Up ahead in the [G]distance, I saw a shimmering [D]light',
                            'My head grew heavy and my sight grew [Em]dim, I had to stop for the [F#]night'
                        ]
                    },
                    {
                        label: 'Chorus',
                        lines: [
                            'Welcome to the Hotel Cali[G]fornia [D]',
                            'Such a [F#]lovely place (Such a lovely place)',
                            'Such a [Bm]lovely face',
                            'Plenty of room at the Hotel Cali[G]fornia [D]',
                            'Any [Em]time of year (Any time of year)',
                            'You can [F#]find it here'
                        ]
                    }
                ]
            },

        };

        // Data SDK handler
        const dataHandler = {
            onDataChanged(data) {
                comments = data.filter(item => item.type === 'comment');
                users = data.filter(item => item.type === 'user');
                renderComments();
            }
        };

        // Element SDK functions
        async function render(config) {
            document.getElementById('site-title').textContent = config.site_title || defaultConfig.site_title;
            document.getElementById('tagline').textContent = config.tagline || defaultConfig.tagline;
            document.getElementById('popular-title').textContent = config.popular_title || defaultConfig.popular_title;
            document.getElementById('alphabet-title').textContent = config.alphabet_title || defaultConfig.alphabet_title;
            document.getElementById('type-title').textContent = config.type_title || defaultConfig.type_title;

            // Apply colors
            const primaryColor = config.primary_color || defaultConfig.primary_color;
            const secondaryColor = config.secondary_color || defaultConfig.secondary_color;

            document.documentElement.style.setProperty('--primary-color', primaryColor);
            document.documentElement.style.setProperty('--secondary-color', secondaryColor);
        }

        function mapToCapabilities(config) {
            return {
                recolorables: [
                    {
                        get: () => config.primary_color || defaultConfig.primary_color,
                        set: (value) => {
                            config.primary_color = value;
                            if (window.elementSdk) {
                                window.elementSdk.setConfig({ primary_color: value });
                            }
                        }
                    },
                    {
                        get: () => config.secondary_color || defaultConfig.secondary_color,
                        set: (value) => {
                            config.secondary_color = value;
                            if (window.elementSdk) {
                                window.elementSdk.setConfig({ secondary_color: value });
                            }
                        }
                    }
                ],
                borderables: [],
                fontEditable: undefined,
                fontSizeable: undefined
            };
        }

        function mapToEditPanelValues(config) {
            return new Map([
                ["site_title", config.site_title || defaultConfig.site_title],
                ["tagline", config.tagline || defaultConfig.tagline],
                ["popular_title", config.popular_title || defaultConfig.popular_title],
                ["alphabet_title", config.alphabet_title || defaultConfig.alphabet_title],
                ["type_title", config.type_title || defaultConfig.type_title]
            ]);
        }

        // Interactive functions
        function showNotification(message, type = 'info', duration = 3000) {
            const container = document.getElementById('notification-container');
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.textContent = message;

            container.appendChild(notification);

            // Show notification
            setTimeout(() => notification.classList.add('show'), 100);

            // Hide and remove notification
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => container.removeChild(notification), 300);
            }, duration);
        }

        function createParticles(x, y, count = 5) {
            const container = document.getElementById('particle-container');

            for (let i = 0; i < count; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = x + 'px';
                particle.style.top = y + 'px';
                particle.style.animationDelay = (i * 0.1) + 's';

                container.appendChild(particle);

                // Remove particle after animation
                setTimeout(() => {
                    if (container.contains(particle)) {
                        container.removeChild(particle);
                    }
                }, 2000);
            }
        }

        function createRipple(element, event) {
            const rect = element.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = event.clientX - rect.left - size / 2;
            const y = event.clientY - rect.top - size / 2;

            const ripple = document.createElement('div');
            ripple.className = 'ripple';
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';

            element.style.position = 'relative';
            element.appendChild(ripple);

            setTimeout(() => {
                if (element.contains(ripple)) {
                    element.removeChild(ripple);
                }
            }, 600);
        }

        function playChordStrum(element) {
            element.classList.add('chord-strum');
            setTimeout(() => element.classList.remove('chord-strum'), 300);

            // Create visual feedback
            const rect = element.getBoundingClientRect();
            createParticles(rect.left + rect.width / 2, rect.top + rect.height / 2, 3);
        }



        function showProgress(percentage) {
            const container = document.getElementById('progress-container');
            const fill = document.getElementById('progress-fill');

            container.classList.remove('hidden');
            fill.style.width = percentage + '%';

            if (percentage >= 100) {
                setTimeout(() => {
                    container.classList.add('hidden');
                    fill.style.width = '0%';
                }, 1000);
            }
        }

        // Initialize SDKs
        async function initializeApp() {
            try {
                if (window.dataSdk) {
                    const initResult = await window.dataSdk.init(dataHandler);
                    if (!initResult.isOk) {
                        console.error("Failed to initialize data SDK");
                    }
                }

                if (window.elementSdk) {
                    await window.elementSdk.init({
                        defaultConfig,
                        render,
                        mapToCapabilities,
                        mapToEditPanelValues
                    });
                }

                // Initialize chord diagrams
                initializeChordDiagrams();
            } catch (error) {
                console.error("Failed to initialize SDKs:", error);
            }
        }

        // Chord diagram functions
        function createChordDiagram(containerId, chordName) {
            const container = document.getElementById(containerId);
            if (!container || !chordData[chordName]) return;

            const chord = chordData[chordName];
            container.innerHTML = '';

            // Create fretboard
            const fretboard = document.createElement('div');
            fretboard.className = 'fretboard';

            // Add chord name
            const nameLabel = document.createElement('div');
            nameLabel.className = 'chord-name';
            nameLabel.textContent = chordName;
            container.appendChild(nameLabel);

            // Add frets (horizontal lines)
            for (let i = 0; i < 5; i++) {
                const fret = document.createElement('div');
                fret.className = 'fret';
                fret.style.top = `${i * 20}%`;
                fretboard.appendChild(fret);
            }

            // Add strings (vertical lines)
            for (let i = 0; i < 6; i++) {
                const string = document.createElement('div');
                string.className = 'string';
                string.style.left = `${i * 16}%`;
                fretboard.appendChild(string);
            }

            // Add finger positions
            chord.frets.forEach((fret, stringIndex) => {
                if (fret > 0) {
                    const finger = document.createElement('div');
                    finger.className = 'finger-position';
                    finger.style.left = `${stringIndex * 16}%`;
                    finger.style.top = `${(fret - 0.5) * 20}%`;
                    fretboard.appendChild(finger);
                } else if (fret === 0) {
                    // Open string
                    const open = document.createElement('div');
                    open.className = 'open-string';
                    open.style.left = `${stringIndex * 16}%`;
                    open.textContent = 'O';
                    container.appendChild(open);
                } else if (fret === -1) {
                    // Muted string
                    const muted = document.createElement('div');
                    muted.className = 'muted-string';
                    muted.style.left = `${stringIndex * 16}%`;
                    muted.textContent = 'X';
                    container.appendChild(muted);
                }
            });

            container.appendChild(fretboard);
        }

        function initializeChordDiagrams() {
            // Initialize popular chord diagrams
            ['C', 'G', 'Am', 'F', 'D', 'Em'].forEach(chord => {
                createChordDiagram(`chord-${chord}`, chord);
            });
        }

        // Date formatting function
        function formatDate(timestamp) {
            const date = new Date(timestamp);
            const day = date.getDate().toString().padStart(2, '0');
            const month = (date.getMonth() + 1).toString().padStart(2, '0');
            const year = date.getFullYear();
            const hours = date.getHours().toString().padStart(2, '0');
            const minutes = date.getMinutes().toString().padStart(2, '0');

            return `${day}/${month}/${year} ${hours}:${minutes}`;
        }

        // Theme toggle
        function toggleTheme() {
            isDarkMode = !isDarkMode;
            const body = document.body;
            const themeIcon = document.getElementById('theme-icon');

            if (isDarkMode) {
                body.className = body.className.replace('light-mode', 'dark-mode');
                themeIcon.textContent = '🌟';
            } else {
                body.className = body.className.replace('dark-mode', 'light-mode');
                themeIcon.textContent = '☀️';
            }
        }

        // Modal functions
        function showLoginModal() {
            document.getElementById('login-modal').classList.remove('hidden');
        }

        function hideLoginModal() {
            document.getElementById('login-modal').classList.add('hidden');
            document.getElementById('login-email').value = '';
            document.getElementById('login-password').value = '';
        }

        function showRegisterModal() {
            document.getElementById('register-modal').classList.remove('hidden');
        }

        function hideRegisterModal() {
            document.getElementById('register-modal').classList.add('hidden');
            document.getElementById('register-username').value = '';
            document.getElementById('register-email').value = '';
            document.getElementById('register-password').value = '';
        }

        // Authentication functions
        async function handleRegister(event) {
            event.preventDefault();
            const username = document.getElementById('register-username').value.trim();
            const email = document.getElementById('register-email').value.trim();
            const password = document.getElementById('register-password').value;

            if (!username || !email || !password) return;

            const submitBtn = document.getElementById('register-submit-btn');
            const loading = document.getElementById('register-loading');

            submitBtn.disabled = true;
            loading.classList.remove('hidden');

            try {
                // Check if user already exists
                const existingUser = users.find(user => user.email === email);
                if (existingUser) {
                    alert('Email sudah terdaftar. Silakan gunakan email lain atau login.');
                    return;
                }

                if (window.dataSdk) {
                    const result = await window.dataSdk.create({
                        id: Date.now().toString(),
                        username: username,
                        email: email,
                        password: password, // In real app, this should be hashed
                        timestamp: new Date().toISOString(),
                        type: 'user'
                    });

                    if (result.isOk) {
                        alert('Registrasi berhasil! Silakan login dengan akun Anda.');
                        hideRegisterModal();
                        showLoginModal();
                    } else {
                        alert('Gagal mendaftar. Silakan coba lagi.');
                    }
                }
            } catch (error) {
                console.error('Register error:', error);
                alert('Terjadi kesalahan. Silakan coba lagi.');
            } finally {
                submitBtn.disabled = false;
                loading.classList.add('hidden');
            }
        }

        async function handleLogin(event) {
    event.preventDefault();
    const email = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;

    if (!email || !password) {
        alert("Email dan password harus diisi!");
        return;
    }

    const submitBtn = document.getElementById('login-submit-btn');
    const loading = document.getElementById('login-loading');

    submitBtn.disabled = true;
    loading.classList.remove('hidden');

    try {
        const response = await fetch('login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`
        });

        const result = await response.json();

        if (result.success) {
             currentUser = {
                username: result.username,
                email: email,
                id: result.user_id || Date.now().toString() // tambahkan user_id jika ada dari response
            };
            
            // update UI jika login berhasil
            document.getElementById('auth-buttons').classList.add('hidden');
            document.getElementById('user-menu').classList.remove('hidden');
            document.getElementById('username-display').textContent = result.username;
            document.getElementById('user-avatar').textContent = result.username.charAt(0).toUpperCase();
            document.getElementById('comment-form').classList.remove('hidden');
            document.getElementById('login-prompt').classList.add('hidden');
            document.getElementById('lyrics-section').classList.remove('hidden');

            hideLoginModal();
        } else {
            alert(result.message || 'Email atau password salah.');
        }
    } catch (error) {
        console.error('Login error:', error);
        alert('Terjadi kesalahan. Silakan coba lagi.');
    } finally {
        submitBtn.disabled = false;
        loading.classList.add('hidden');
    }
}


        function handleLogout() {
            currentUser = null;

            // Update UI
            document.getElementById('auth-buttons').classList.remove('hidden');
            document.getElementById('user-menu').classList.add('hidden');
            document.getElementById('user-menu').classList.remove('flex');

            // Hide protected features
            document.getElementById('comment-form').classList.add('hidden');
            document.getElementById('login-prompt').classList.remove('hidden');
            document.getElementById('lyrics-section').classList.add('hidden');
        }

        // Comment functionality
        async function handleAddComment(event) {
            event.preventDefault();

            if (!currentUser) {
                showLoginModal();
                return;
            }

            const commentText = document.getElementById('comment-text').value.trim();
            if (!commentText) return;

            if (comments.length >= 999) {
                alert('Maksimum 999 komentar telah tercapai. Silakan hapus beberapa komentar terlebih dahulu.');
                return;
            }

            const submitBtn = document.getElementById('submit-comment-btn');
            const loading = document.getElementById('comment-loading');

            submitBtn.disabled = true;
            loading.classList.remove('hidden');

            try {
                if (window.dataSdk) {
                    const result = await window.dataSdk.create({
                        id: Date.now().toString(),
                        username: currentUser.username,
                        email: currentUser.email,
                        comment: commentText,
                        chord: '',
                        timestamp: new Date().toISOString(),
                        type: 'comment'
                    });

                    if (result.isOk) {
                        document.getElementById('comment-text').value = '';
                    } else {
                        alert('Gagal mengirim komentar. Silakan coba lagi.');
                    }
                }
            } catch (error) {
                console.error('Error adding comment:', error);
                alert('Terjadi kesalahan. Silakan coba lagi.');
            } finally {
                submitBtn.disabled = false;
                loading.classList.add('hidden');
            }
        }

        function renderComments() {
            const commentsList = document.getElementById('comments-list');

            if (comments.length === 0) {
                commentsList.innerHTML = '<div class="glass-effect p-4 rounded-lg text-center"><p class="text-white/60">Belum ada komentar. Jadilah yang pertama!</p></div>';
                return;
            }

            commentsList.innerHTML = comments
                .sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp))
                .map(comment => `
                    <div class="glass-effect p-4 rounded-lg">
                        <div class="flex items-start space-x-3">
                            <div class="user-avatar">
                                ${comment.username.charAt(0).toUpperCase()}
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start mb-2">
                                    <h4 class="font-semibold text-purple-300">${comment.username}</h4>
                                    <span class="text-sm text-white/60">${formatDate(comment.timestamp)}</span>
                                </div>
                                <p class="text-white/90">${comment.comment}</p>
                            </div>
                        </div>
                    </div>
                `).join('');
        }

        // Chord modal functions
        function showChordModal(chordName) {
            // Clean chord name (remove variations like /F#)
            const cleanChordName = chordName.split('/')[0];
            const chord = chordData[cleanChordName];

            if (!chord) return;

            // Set modal content
            document.getElementById('modal-chord-title').textContent = chordName;
            document.getElementById('modal-chord-name').textContent = chord.name;
            document.getElementById('modal-chord-difficulty').textContent = chord.difficulty;

            // Create detailed fingering information
            const fingeringInfo = getDetailedFingeringInfo(cleanChordName);
            document.getElementById('modal-fingering-details').innerHTML = fingeringInfo.positions;
            document.getElementById('modal-chord-tips').textContent = fingeringInfo.tip;

            // Create large chord diagram
            createLargeChordDiagram('modal-chord-diagram', cleanChordName);

            // Show alternatives for certain chords
            const alternativesDiv = document.getElementById('modal-alternatives');
            if (['F', 'B', 'Bm', 'F#'].includes(cleanChordName)) {
                alternativesDiv.classList.remove('hidden');
            } else {
                alternativesDiv.classList.add('hidden');
            }

            // Show modal
            document.getElementById('chord-info-modal').classList.remove('hidden');
        }

        function hideChordModal() {
            document.getElementById('chord-info-modal').classList.add('hidden');
        }

        document.getElementById('register-form').addEventListener('submit', async function (e) {
    e.preventDefault();

    const username = document.getElementById('register-username').value;
    const email = document.getElementById('register-email').value;
    const password = document.getElementById('register-password').value;

    const response = await fetch('register.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username, email, password })
    });

    const result = await response.json();

    if (result.success) {
        alert('Registrasi berhasil!');
    } else {
        alert('Registrasi gagal: ' + result.message);
    }
});
        // Chord popup functions (for lyrics)
        function showChordPopup(chordName, element) {
            const popup = document.getElementById('chord-popup');
            const chordNameEl = document.getElementById('popup-chord-name');
            const chordDiagramEl = document.getElementById('popup-chord-diagram');
            const chordInfoEl = document.getElementById('popup-chord-info');

            // Clean chord name (remove variations like /F#)
            const cleanChordName = chordName.split('/')[0];
            const chord = chordData[cleanChordName];

            if (!chord) return;

            // Set chord info with detailed fingering
            chordNameEl.textContent = chordName;

            // Create detailed chord information
            const fingeringInfo = getFingeringInfo(cleanChordName);
            chordInfoEl.innerHTML = `
                <div style="text-align: left; font-size: 12px; line-height: 1.4;">
                    <div style="margin-bottom: 8px; font-weight: bold; color: #a855f7;">${chord.difficulty}</div>
                    <div style="margin-bottom: 6px; font-weight: bold;">Posisi Jari:</div>
                    ${fingeringInfo.positions}
                    <div style="margin-top: 8px; font-style: italic; color: #cbd5e1;">
                        ${fingeringInfo.tip}
                    </div>
                </div>
            `;

            // Create chord diagram
            createChordDiagramInPopup(chordDiagramEl, cleanChordName);

            // Position popup relative to viewport
            const rect = element.getBoundingClientRect();
            const popupWidth = 250;
            const popupHeight = 300;

            let left = rect.left + (rect.width / 2) - (popupWidth / 2);
            let top = rect.top - popupHeight - 10;

            // Adjust if popup goes off screen
            if (left < 10) left = 10;
            if (left + popupWidth > window.innerWidth - 10) left = window.innerWidth - popupWidth - 10;
            if (top < 10) top = rect.bottom + 10;

            popup.style.position = 'fixed';
            popup.style.left = `${left}px`;
            popup.style.top = `${top}px`;
            popup.style.width = `${popupWidth}px`;
            popup.style.transform = 'none';

            // Show popup
            popup.classList.add('show');

            // Hide after 5 seconds
            setTimeout(() => {
                popup.classList.remove('show');
            }, 5000);
        }

        // Get detailed fingering information for modal
        function getDetailedFingeringInfo(chordName) {
            const chord = chordData[chordName];
            if (!chord) return { positions: '', tip: '' };

            const stringNames = ['E (6th)', 'A (5th)', 'D (4th)', 'G (3rd)', 'B (2nd)', 'E (1st)'];
            const fingerNames = ['', 'Jari 1 (Telunjuk)', 'Jari 2 (Tengah)', 'Jari 3 (Manis)', 'Jari 4 (Kelingking)'];

            let positions = '';
            let hasBarreChord = false;

            // Check for barre chord
            if (chord.fingers) {
                const fingerCounts = {};
                chord.fingers.forEach((finger, index) => {
                    if (finger && finger > 0) {
                        fingerCounts[finger] = (fingerCounts[finger] || 0) + 1;
                    }
                });
                hasBarreChord = Object.values(fingerCounts).some(count => count > 1);
            }

            // Generate position information with better styling
            chord.frets.forEach((fret, stringIndex) => {
                const stringName = stringNames[stringIndex];
                const finger = chord.fingers ? chord.fingers[stringIndex] : null;

                if (fret === -1) {
                    positions += `
                        <div class="fingering-item">
                            <span class="string-name">${stringName}</span>
                            <span class="finger-info finger-muted">Tidak dipetik (X)</span>
                        </div>
                    `;
                } else if (fret === 0) {
                    positions += `
                        <div class="fingering-item">
                            <span class="string-name">${stringName}</span>
                            <span class="finger-info finger-open">Senar terbuka (O)</span>
                        </div>
                    `;
                } else {
                    const fingerName = finger && finger <= 4 ? fingerNames[finger] : `Fret ${fret}`;
                    positions += `
                        <div class="fingering-item">
                            <span class="string-name">${stringName}</span>
                            <span class="finger-info finger-pressed">${fingerName} - Fret ${fret}</span>
                        </div>
                    `;
                }
            });

            // Generate tips based on chord characteristics
            let tip = '';
            switch (chordName) {
                case 'C':
                    tip = 'Chord paling mudah untuk pemula. Pastikan jari tidak menyentuh senar lain. Mulai dengan menekan senar satu per satu, lalu gabungkan.';
                    break;
                case 'G':
                    tip = 'Bentuk jari seperti capit. Jari 3 dan 4 harus kuat menekan senar. Latih perpindahan dari C ke G secara berulang.';
                    break;
                case 'Am':
                    tip = 'Mirip dengan E major tapi tanpa jari di senar E (1st). Mudah dipelajari dan sering digunakan dalam lagu pop.';
                    break;
                case 'F':
                    tip = 'Chord barre pertama yang sulit. Tekan kuat jari telunjuk di semua senar fret 1. Butuh latihan rutin untuk menguasainya.';
                    break;
                case 'D':
                    tip = 'Bentuk segitiga dengan 3 jari. Jangan sampai menyentuh senar E (6th). Chord yang sangat populer dalam musik country dan pop.';
                    break;
                case 'Em':
                    tip = 'Chord termudah! Hanya 2 jari. Cocok untuk pemula yang baru belajar. Sering digunakan dalam lagu ballad.';
                    break;
                case 'A':
                    tip = 'Ketiga jari berjajar di fret 2. Pastikan senar E (1st) dan E (6th) terbuka. Chord yang sangat bright dan ceria.';
                    break;
                case 'E':
                    tip = 'Chord dasar yang penting. Bentuk jari akan sering digunakan untuk chord lain. Dasar untuk belajar chord barre.';
                    break;
                default:
                    if (hasBarreChord) {
                        tip = 'Chord barre - tekan kuat jari telunjuk untuk menutup beberapa senar sekaligus. Butuh kekuatan jari yang konsisten.';
                    } else if (chordName.includes('7')) {
                        tip = 'Chord 7th memberikan nuansa blues dan jazz. Latih transisi dari chord dasar ke 7th untuk variasi yang menarik.';
                    } else if (chordName.includes('m')) {
                        tip = 'Chord minor memberikan nuansa sedih atau melankolis. Sangat ekspresif untuk lagu-lagu emosional.';
                    } else if (chordName.includes('sus')) {
                        tip = 'Chord suspended menciptakan ketegangan yang ingin diselesaikan. Bagus untuk intro atau bridge lagu.';
                    } else if (chordName.includes('dim')) {
                        tip = 'Chord diminished memberikan nuansa tegang dan dramatis. Sering digunakan sebagai passing chord.';
                    } else {
                        tip = 'Latih chord ini perlahan, pastikan setiap senar berbunyi jelas. Fokus pada posisi jari yang tepat.';
                    }
            }

            return { positions, tip };
        }

        // Get detailed fingering information for popup
        function getFingeringInfo(chordName) {
            const chord = chordData[chordName];
            if (!chord) return { positions: '', tip: '' };

            const stringNames = ['E (6th)', 'A (5th)', 'D (4th)', 'G (3rd)', 'B (2nd)', 'E (1st)'];
            const fingerNames = ['', 'Jari 1 (Telunjuk)', 'Jari 2 (Tengah)', 'Jari 3 (Manis)', 'Jari 4 (Kelingking)'];

            let positions = '';
            let hasBarreChord = false;

            // Check for barre chord
            if (chord.fingers) {
                const fingerCounts = {};
                chord.fingers.forEach((finger, index) => {
                    if (finger && finger > 0) {
                        fingerCounts[finger] = (fingerCounts[finger] || 0) + 1;
                    }
                });
                hasBarreChord = Object.values(fingerCounts).some(count => count > 1);
            }

            // Generate position information
            chord.frets.forEach((fret, stringIndex) => {
                const stringName = stringNames[stringIndex];
                const finger = chord.fingers ? chord.fingers[stringIndex] : null;

                if (fret === -1) {
                    positions += `<div>• ${stringName}: <span style="color: #ef4444;">Tidak dipetik (X)</span></div>`;
                } else if (fret === 0) {
                    positions += `<div>• ${stringName}: <span style="color: #10b981;">Senar terbuka (O)</span></div>`;
                } else {
                    const fingerName = finger && finger <= 4 ? fingerNames[finger] : `Fret ${fret}`;
                    positions += `<div>• ${stringName}: <span style="color: #3b82f6;">${fingerName} - Fret ${fret}</span></div>`;
                }
            });

            // Generate tips based on chord characteristics
            let tip = '';
            switch (chordName) {
                case 'C':
                    tip = 'Chord paling mudah untuk pemula. Pastikan jari tidak menyentuh senar lain.';
                    break;
                case 'G':
                    tip = 'Bentuk jari seperti capit. Jari 3 dan 4 harus kuat menekan senar.';
                    break;
                case 'Am':
                    tip = 'Mirip dengan E major tapi tanpa jari di senar E (1st). Mudah dipelajari.';
                    break;
                case 'F':
                    tip = 'Chord barre pertama yang sulit. Tekan kuat jari telunjuk di semua senar fret 1.';
                    break;
                case 'D':
                    tip = 'Bentuk segitiga dengan 3 jari. Jangan sampai menyentuh senar E (6th).';
                    break;
                case 'Em':
                    tip = 'Chord termudah! Hanya 2 jari. Cocok untuk pemula yang baru belajar.';
                    break;
                case 'A':
                    tip = 'Ketiga jari berjajar di fret 2. Pastikan senar E (1st) dan E (6th) terbuka.';
                    break;
                case 'E':
                    tip = 'Chord dasar yang penting. Bentuk jari akan sering digunakan untuk chord lain.';
                    break;
                default:
                    if (hasBarreChord) {
                        tip = 'Chord barre - tekan kuat jari telunjuk untuk menutup beberapa senar sekaligus.';
                    } else if (chordName.includes('7')) {
                        tip = 'Chord 7th memberikan nuansa blues dan jazz. Latih transisi dari chord dasar.';
                    } else if (chordName.includes('m')) {
                        tip = 'Chord minor memberikan nuansa sedih atau melankolis.';
                    } else if (chordName.includes('sus')) {
                        tip = 'Chord suspended menciptakan ketegangan yang ingin diselesaikan.';
                    } else if (chordName.includes('dim')) {
                        tip = 'Chord diminished memberikan nuansa tegang dan dramatis.';
                    } else {
                        tip = 'Latih chord ini perlahan, pastikan setiap senar berbunyi jelas.';
                    }
            }

            return { positions, tip };
        }

        // Create large chord diagram for modal
        function createLargeChordDiagram(containerId, chordName) {
            const container = document.getElementById(containerId);
            if (!container || !chordData[chordName]) return;

            const chord = chordData[chordName];
            container.innerHTML = '';

            // Create fretboard
            const fretboard = document.createElement('div');
            fretboard.className = 'fretboard';

            // Add chord name
            const nameLabel = document.createElement('div');
            nameLabel.className = 'chord-name';
            nameLabel.textContent = chordName;
            container.appendChild(nameLabel);

            // Add frets (horizontal lines)
            for (let i = 0; i < 5; i++) {
                const fret = document.createElement('div');
                fret.className = 'fret';
                fret.style.top = `${i * 20}%`;
                fretboard.appendChild(fret);
            }

            // Add strings (vertical lines)
            for (let i = 0; i < 6; i++) {
                const string = document.createElement('div');
                string.className = 'string';
                string.style.left = `${i * 16}%`;
                fretboard.appendChild(string);
            }

            // Add finger positions with finger numbers
            chord.frets.forEach((fret, stringIndex) => {
                if (fret > 0) {
                    const finger = document.createElement('div');
                    finger.className = 'finger-position';
                    finger.style.left = `${stringIndex * 16}%`;
                    finger.style.top = `${(fret - 0.5) * 20}%`;

                    // Add finger number if available
                    const fingerNumber = chord.fingers ? chord.fingers[stringIndex] : null;
                    if (fingerNumber && fingerNumber <= 4) {
                        finger.textContent = fingerNumber;
                    }

                    fretboard.appendChild(finger);
                } else if (fret === 0) {
                    // Open string
                    const open = document.createElement('div');
                    open.className = 'open-string';
                    open.style.left = `${stringIndex * 16}%`;
                    open.textContent = 'O';
                    container.appendChild(open);
                } else if (fret === -1) {
                    // Muted string
                    const muted = document.createElement('div');
                    muted.className = 'muted-string';
                    muted.style.left = `${stringIndex * 16}%`;
                    muted.textContent = 'X';
                    container.appendChild(muted);
                }
            });

            container.appendChild(fretboard);
        }

        function createChordDiagramInPopup(container, chordName) {
            const chord = chordData[chordName];
            if (!chord) return;

            container.innerHTML = '';

            // Create fretboard
            const fretboard = document.createElement('div');
            fretboard.className = 'fretboard';
            fretboard.style.position = 'absolute';
            fretboard.style.top = '15px';
            fretboard.style.left = '15px';
            fretboard.style.right = '15px';
            fretboard.style.bottom = '15px';

            // Add frets (horizontal lines)
            for (let i = 0; i < 5; i++) {
                const fret = document.createElement('div');
                fret.className = 'fret';
                fret.style.position = 'absolute';
                fret.style.left = '0';
                fret.style.right = '0';
                fret.style.height = '2px';
                fret.style.background = '#333';
                fret.style.top = `${i * 20}%`;
                fretboard.appendChild(fret);
            }

            // Add strings (vertical lines)
            for (let i = 0; i < 6; i++) {
                const string = document.createElement('div');
                string.className = 'string';
                string.style.position = 'absolute';
                string.style.top = '0';
                string.style.bottom = '0';
                string.style.width = '1px';
                string.style.background = '#666';
                string.style.left = `${i * 16}%`;
                fretboard.appendChild(string);
            }

            // Add finger positions
            chord.frets.forEach((fret, stringIndex) => {
                if (fret > 0) {
                    const finger = document.createElement('div');
                    finger.className = 'finger-position';
                    finger.style.position = 'absolute';
                    finger.style.width = '12px';
                    finger.style.height = '12px';
                    finger.style.background = '#333';
                    finger.style.borderRadius = '50%';
                    finger.style.transform = 'translate(-50%, -50%)';
                    finger.style.zIndex = '10';
                    finger.style.left = `${stringIndex * 16}%`;
                    finger.style.top = `${(fret - 0.5) * 20}%`;
                    fretboard.appendChild(finger);
                } else if (fret === 0) {
                    // Open string
                    const open = document.createElement('div');
                    open.className = 'open-string';
                    open.style.position = 'absolute';
                    open.style.top = '-8px';
                    open.style.width = '8px';
                    open.style.height = '8px';
                    open.style.borderRadius = '50%';
                    open.style.fontSize = '8px';
                    open.style.display = 'flex';
                    open.style.alignItems = 'center';
                    open.style.justifyContent = 'center';
                    open.style.fontWeight = 'bold';
                    open.style.transform = 'translateX(-50%)';
                    open.style.background = 'white';
                    open.style.border = '2px solid #333';
                    open.style.color = '#333';
                    open.style.left = `${stringIndex * 16}%`;
                    open.textContent = 'O';
                    container.appendChild(open);
                } else if (fret === -1) {
                    // Muted string
                    const muted = document.createElement('div');
                    muted.className = 'muted-string';
                    muted.style.position = 'absolute';
                    muted.style.top = '-8px';
                    muted.style.width = '8px';
                    muted.style.height = '8px';
                    muted.style.borderRadius = '50%';
                    muted.style.fontSize = '8px';
                    muted.style.display = 'flex';
                    muted.style.alignItems = 'center';
                    muted.style.justifyContent = 'center';
                    muted.style.fontWeight = 'bold';
                    muted.style.transform = 'translateX(-50%)';
                    muted.style.background = '#333';
                    muted.style.color = 'white';
                    muted.style.left = `${stringIndex * 16}%`;
                    muted.textContent = 'X';
                    container.appendChild(muted);
                }
            });

            container.appendChild(fretboard);
        }

        // Song functions
        function displaySong(songKey) {
            const song = songData[songKey];
            if (!song) return;

            currentSong = song;

            // Show song header
            document.getElementById('song-header').classList.remove('hidden');
            document.getElementById('song-title').textContent = song.title;
            document.getElementById('song-artist').textContent = song.artist;
            document.getElementById('current-key').textContent = `Key: ${song.key}`;

            // Format lyrics with chords positioned above text
            let formattedContent = '';
            song.sections.forEach(section => {
                formattedContent += `<div class="chord-section">`;
                formattedContent += `<div class="section-label">${section.label}</div>`;
                section.lines.forEach(line => {
                    // Create chord line and lyric line
                    let chordLine = '';
                    let lyricLine = '';
                    let currentPos = 0;

                    // Find all chord positions
                    const chordMatches = [...line.matchAll(/\[([^\]]+)\]/g)];

                    if (chordMatches.length > 0) {
                        chordMatches.forEach((match, index) => {
                            const chordName = match[1];
                            const chordPos = match.index;

                            // Add spaces to chord line to align with text position
                            const textBeforeChord = line.substring(currentPos, chordPos);
                            chordLine += ' '.repeat(textBeforeChord.length);

                            // Add chord with clickable span
                            chordLine += `<span class="chord-clickable" data-chord="${chordName}">${chordName}</span>`;

                            // Add text to lyric line
                            lyricLine += textBeforeChord;

                            currentPos = chordPos + match[0].length;
                        });

                        // Add remaining text
                        if (currentPos < line.length) {
                            lyricLine += line.substring(currentPos);
                        }

                        // Create the formatted lines
                        formattedContent += `<div class="lyrics-line">`;
                        formattedContent += `<div class="chord-line" style="color: #a855f7; font-weight: bold; font-size: 14px; line-height: 1.2; margin-bottom: 2px; min-height: 18px;">${chordLine}</div>`;
                        formattedContent += `<div class="lyric-text" style="line-height: 1.2;">${lyricLine}</div>`;
                        formattedContent += `</div>`;
                    } else {
                        // Line without chords
                        const cleanLine = line.replace(/\[([^\]]+)\]/g, '');
                        formattedContent += `<div class="lyrics-line">`;
                        formattedContent += `<div class="chord-line" style="min-height: 18px;"></div>`;
                        formattedContent += `<div class="lyric-text" style="line-height: 1.2;">${cleanLine}</div>`;
                        formattedContent += `</div>`;
                    }
                });
                formattedContent += `</div>`;
            });

            document.getElementById('song-content').innerHTML = formattedContent;

            // Add click listeners to chords
            document.querySelectorAll('.chord-clickable').forEach(chord => {
                chord.addEventListener('click', function () {
                    showChordPopup(this.dataset.chord, this);
                });
            });
        }

        // Chord display functions
        function showChordsByNote(note) {
            const alphabetChords = document.getElementById('alphabet-chords');
            const chords = Object.entries(chordData).filter(([key]) => key.startsWith(note));

            alphabetChords.innerHTML = chords.map(([key, data]) => `
                <div class="glass-effect p-4 rounded-lg text-center chord-button transition-all duration-300 cursor-pointer" data-chord="${key}">
                    <div class="chord-diagram mb-3 mx-auto" id="alphabet-chord-${key}"></div>
                    <h3 class="font-semibold text-lg">${data.name}</h3>
                    <p class="text-sm opacity-70">${data.difficulty}</p>
                </div>
            `).join('');

            // Create diagrams for new chords
            chords.forEach(([key]) => {
                createChordDiagram(`alphabet-chord-${key}`, key);
            });
        }

        function showChordsByType(type) {
            const typeChords = document.getElementById('type-chords');
            let filteredChords = [];

            switch (type) {
                case 'major':
                    filteredChords = Object.entries(chordData).filter(([key]) => !key.includes('m') && !key.includes('7') && !key.includes('sus') && !key.includes('dim'));
                    break;
                case 'minor':
                    filteredChords = Object.entries(chordData).filter(([key]) => key.includes('m') && !key.includes('7') && !key.includes('dim'));
                    break;
                case '7th':
                    filteredChords = Object.entries(chordData).filter(([key]) => key.includes('7'));
                    break;
                case 'sus':
                    filteredChords = Object.entries(chordData).filter(([key]) => key.includes('sus'));
                    break;
                case 'dim':
                    filteredChords = Object.entries(chordData).filter(([key]) => key.includes('dim'));
                    break;
            }

            typeChords.innerHTML = filteredChords.map(([key, data]) => `
                <div class="glass-effect p-4 rounded-lg text-center chord-button transition-all duration-300 cursor-pointer" data-chord="${key}">
                    <div class="chord-diagram mb-3 mx-auto" id="type-chord-${key}"></div>
                    <h3 class="font-semibold text-lg">${data.name}</h3>
                    <p class="text-sm opacity-70">${data.difficulty}</p>
                </div>
            `).join('');

            // Create diagrams for new chords
            filteredChords.forEach(([key]) => {
                createChordDiagram(`type-chord-${key}`, key);
            });
        }

        // Search functionality
        function handleSearch() {
            const query = document.getElementById('search-input').value.toLowerCase().trim();

            if (!query) {
                hideSearchResults();
                return;
            }

            // Search chords
            const chordResults = Object.entries(chordData).filter(([key, data]) =>
                key.toLowerCase().includes(query) ||
                data.name.toLowerCase().includes(query)
            );

            // Search songs (only if user is logged in)
            let songResults = [];
            if (currentUser) {
                songResults = Object.entries(songData).filter(([key, data]) =>
                    data.title.toLowerCase().includes(query) ||
                    data.artist.toLowerCase().includes(query) ||
                    key.toLowerCase().includes(query)
                );
            }

            showSearchResults(chordResults, songResults, query);
        }

        function showSearchResults(chordResults, songResults, query) {
            const searchResultsDiv = document.getElementById('search-results');
            const chordResultsDiv = document.getElementById('chord-results');
            const songResultsDiv = document.getElementById('song-results');

            // Clear previous results
            chordResultsDiv.innerHTML = '';
            songResultsDiv.innerHTML = '';

            // Show chord results
            if (chordResults.length > 0) {
                chordResultsDiv.innerHTML = `
                    <div class="search-section-title">Chord (${chordResults.length})</div>
                    ${chordResults.slice(0, 5).map(([key, data]) => `
                        <div class="search-result-item" data-type="chord" data-key="${key}">
                            <div class="search-result-title">${key} - ${data.name}</div>
                            <div class="search-result-subtitle">${data.difficulty}</div>
                        </div>
                    `).join('')}
                    ${chordResults.length > 5 ? `<div class="text-xs text-white/60 p-2">Dan ${chordResults.length - 5} chord lainnya...</div>` : ''}
                `;
            }

            // Show song results (only if user is logged in)
            if (currentUser && songResults.length > 0) {
                songResultsDiv.innerHTML = `
                    <div class="search-section-title">Lagu (${songResults.length})</div>
                    ${songResults.map(([key, data]) => `
                        <div class="search-result-item" data-type="song" data-key="${key}">
                            <div class="search-result-title">${data.title}</div>
                            <div class="search-result-subtitle">oleh ${data.artist} • Key: ${data.key}</div>
                        </div>
                    `).join('')}
                `;
            }

            // Show results if there are any
            if (chordResults.length > 0 || songResults.length > 0) {
                searchResultsDiv.classList.remove('hidden');

                // Add click listeners to results
                document.querySelectorAll('.search-result-item').forEach(item => {
                    item.addEventListener('click', function () {
                        const type = this.dataset.type;
                        const key = this.dataset.key;

                        if (type === 'chord') {
                            handleChordSearchResult(key);
                        } else if (type === 'song') {
                            handleSongSearchResult(key);
                        }

                        hideSearchResults();
                        document.getElementById('search-input').value = '';
                    });
                });
            } else {
                hideSearchResults();
            }
        }

        function handleChordSearchResult(chordKey) {
            // Show chord in alphabet section
            const alphabetChords = document.getElementById('alphabet-chords');
            const chordData_item = chordData[chordKey];

            alphabetChords.innerHTML = `
                <div class="glass-effect p-4 rounded-lg text-center chord-button transition-all duration-300 cursor-pointer" data-chord="${chordKey}">
                    <div class="chord-diagram mb-3 mx-auto" id="search-chord-${chordKey}"></div>
                    <h3 class="font-semibold text-lg">${chordData_item.name}</h3>
                    <p class="text-sm opacity-70">${chordData_item.difficulty}</p>
                </div>
            `;

            // Create diagram
            createChordDiagram(`search-chord-${chordKey}`, chordKey);

            // Scroll to results
            document.getElementById('alphabet-title').scrollIntoView({ behavior: 'smooth' });
        }

        function handleSongSearchResult(songKey) {
            // Display the song
            displaySong(songKey);

            // Scroll to lyrics section
            document.getElementById('lyrics-section').scrollIntoView({ behavior: 'smooth' });
        }

        function hideSearchResults() {
            document.getElementById('search-results').classList.add('hidden');
        }

        // Typing text animation
        function initTypingAnimation() {
            const typingText = ' Feel The Magic In Every Tone You Make ';
            const taglineElement = document.getElementById('tagline');
            let currentText = '';
            let isDeleting = false;
            let charIndex = 0;

            function typeText() {
                if (!isDeleting) {
                    // Typing phase
                    currentText = typingText.substring(0, charIndex + 1);
                    charIndex++;

                    if (charIndex === typingText.length) {
                        // Finished typing, wait then start deleting
                        setTimeout(() => {
                            isDeleting = true;
                            typeText();
                        }, 2000); // Wait 2 seconds before deleting
                        return;
                    }
                } else {
                    // Deleting phase
                    currentText = typingText.substring(0, charIndex);
                    charIndex--;

                    if (charIndex < 0) {
                        // Finished deleting, start typing again
                        isDeleting = false;
                        charIndex = 0;
                        setTimeout(() => {
                            typeText();
                        }, 500); // Wait 0.5 seconds before typing again
                        return;
                    }
                }

                taglineElement.textContent = currentText;

                // Set different speeds for typing and deleting
                const speed = isDeleting ? 50 : 100; // Faster deleting, slower typing
                setTimeout(typeText, speed);
            }

            // Start the animation
            typeText();
        }

        // Interactive Animation Functions
        function createAnimatedBackground() {
            const bg = document.getElementById('animated-bg');

            // Create floating music notes
            function createMusicNote() {
                const notes = ['♪', '♫', '♬', '♩', '♭', '♯'];
                const note = document.createElement('div');
                note.className = 'floating-music-note';
                note.textContent = notes[Math.floor(Math.random() * notes.length)];
                note.style.left = Math.random() * 100 + '%';
                note.style.animationDelay = Math.random() * 8 + 's';
                note.style.animationDuration = (8 + Math.random() * 4) + 's';
                bg.appendChild(note);

                setTimeout(() => {
                    if (bg.contains(note)) bg.removeChild(note);
                }, 12000);
            }

            // Create floating chord symbols
            function createChordSymbol() {
                const chords = ['C', 'G', 'Am', 'F', 'D', 'Em', 'Dm', 'A7'];
                const symbol = document.createElement('div');
                symbol.className = 'floating-chord-symbol';
                symbol.textContent = chords[Math.floor(Math.random() * chords.length)];
                symbol.style.left = Math.random() * 100 + '%';
                symbol.style.animationDelay = Math.random() * 12 + 's';
                symbol.style.animationDuration = (12 + Math.random() * 6) + 's';
                bg.appendChild(symbol);

                setTimeout(() => {
                    if (bg.contains(symbol)) bg.removeChild(symbol);
                }, 18000);
            }

            // Create pulse circles
            function createPulseCircle() {
                const circle = document.createElement('div');
                circle.className = 'pulse-circle';
                circle.style.left = Math.random() * 100 + '%';
                circle.style.top = Math.random() * 100 + '%';
                circle.style.width = (50 + Math.random() * 100) + 'px';
                circle.style.height = circle.style.width;
                circle.style.animationDelay = Math.random() * 6 + 's';
                bg.appendChild(circle);

                setTimeout(() => {
                    if (bg.contains(circle)) bg.removeChild(circle);
                }, 6000);
            }



            // Start creating elements
            setInterval(createMusicNote, 2000);
            setInterval(createChordSymbol, 3000);
            setInterval(createPulseCircle, 4000);
        }



        // Scroll-triggered animations
        function initScrollAnimations() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            // Observe all scroll-animated elements
            document.querySelectorAll('.scroll-fade-in, .scroll-slide-left, .scroll-slide-right').forEach(el => {
                observer.observe(el);
            });
        }

        // Enhanced particle effects
        function createEnhancedParticles(x, y, count = 8, type = 'default') {
            const container = document.getElementById('particle-container');

            for (let i = 0; i < count; i++) {
                const particle = document.createElement('div');

                if (type === 'chord') {
                    particle.textContent = '♪';
                    particle.style.fontSize = '12px';
                    particle.style.color = '#a855f7';
                } else if (type === 'magic') {
                    particle.textContent = '✨';
                    particle.style.fontSize = '10px';
                } else {
                    particle.className = 'particle';
                }

                particle.style.position = 'absolute';
                particle.style.left = x + 'px';
                particle.style.top = y + 'px';
                particle.style.pointerEvents = 'none';
                particle.style.zIndex = '999';

                // Random direction and speed
                const angle = (Math.PI * 2 * i) / count;
                const velocity = 50 + Math.random() * 50;
                const finalX = x + Math.cos(angle) * velocity;
                const finalY = y + Math.sin(angle) * velocity;

                particle.style.animation = `particleExplode 1s ease-out forwards`;
                particle.style.setProperty('--final-x', finalX + 'px');
                particle.style.setProperty('--final-y', finalY + 'px');

                container.appendChild(particle);

                setTimeout(() => {
                    if (container.contains(particle)) {
                        container.removeChild(particle);
                    }
                }, 1000);
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function () {
            initializeApp();
            initTypingAnimation();
            createAnimatedBackground();
            initScrollAnimations();

            // Interactive features
            document.getElementById('theme-toggle').addEventListener('click', toggleTheme);

            // Auth buttons
            document.getElementById('login-btn').addEventListener('click', showLoginModal);
            document.getElementById('register-btn').addEventListener('click', showRegisterModal);
            document.getElementById('login-prompt-btn').addEventListener('click', showLoginModal);
            document.getElementById('logout-btn').addEventListener('click', handleLogout);

            // Modal controls
            document.getElementById('cancel-login').addEventListener('click', hideLoginModal);
            document.getElementById('cancel-register').addEventListener('click', hideRegisterModal);
            document.getElementById('login-form').addEventListener('submit', handleLogin);
            document.getElementById('register-form').addEventListener('submit', handleRegister);

            // Comments
            document.getElementById('add-comment-form').addEventListener('submit', handleAddComment);

            // Search
            document.getElementById('search-btn').addEventListener('click', handleSearch);
            document.getElementById('search-input').addEventListener('keypress', function (e) {
                if (e.key === 'Enter') handleSearch();
            });

            // Real-time search as user types
            document.getElementById('search-input').addEventListener('input', function () {
                const query = this.value.trim();
                if (query.length >= 2) {
                    handleSearch();
                } else {
                    hideSearchResults();
                }
            });

            // Hide search results when clicking outside
            document.addEventListener('click', function (e) {
                const searchContainer = e.target.closest('.relative');
                const searchResults = document.getElementById('search-results');
                if (!searchContainer || !searchContainer.contains(document.getElementById('search-input'))) {
                    hideSearchResults();
                }
            });

            // Song selection
            document.querySelectorAll('.song-card').forEach(card => {
                card.addEventListener('click', function () {
                    displaySong(this.dataset.song);
                });
            });

            // Alphabet buttons
            document.querySelectorAll('.alphabet-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    showChordsByNote(this.dataset.note);
                });
            });

            // Type buttons
            document.querySelectorAll('.type-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    showChordsByType(this.dataset.type);
                });
            });

            // Close modals on outside click
            document.getElementById('login-modal').addEventListener('click', function (e) {
                if (e.target === this) hideLoginModal();
            });

            document.getElementById('register-modal').addEventListener('click', function (e) {
                if (e.target === this) hideRegisterModal();
            });

            // Modal controls
            document.getElementById('close-chord-modal').addEventListener('click', hideChordModal);
            document.getElementById('close-chord-modal-btn').addEventListener('click', hideChordModal);

            // Close chord modal on outside click
            document.getElementById('chord-info-modal').addEventListener('click', function (e) {
                if (e.target === this) hideChordModal();
            });

            // Add click listeners to all chord elements with interactive effects
            document.addEventListener('click', function (e) {
                // Handle chord card clicks (popular chords, alphabet, type sections)
                if (e.target.closest('.chord-card') || e.target.closest('[data-chord]')) {
                    const element = e.target.closest('.chord-card') || e.target.closest('[data-chord]');
                    const chordName = element.dataset.chord;

                    if (chordName && chordData[chordName]) {
                        // Add interactive effects
                        createRipple(element, e);
                        playChordStrum(element);

                        // Enhanced particle effects
                        const rect = element.getBoundingClientRect();
                        createEnhancedParticles(
                            rect.left + rect.width / 2,
                            rect.top + rect.height / 2,
                            12,
                            'chord'
                        );

                        // Show progress bar
                        showProgress(0);
                        setTimeout(() => showProgress(50), 100);
                        setTimeout(() => showProgress(100), 200);

                        // Show modal with delay for effect
                        setTimeout(() => showChordModal(chordName), 300);
                    }
                }

                // Add ripple effect to interactive buttons
                if (e.target.closest('.interactive-hover')) {
                    const element = e.target.closest('.interactive-hover');
                    createRipple(element, e);
                }
            });




        });
    </script>
    <script>(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'991f0c9c01cefede',t:'MTc2MTAzMTgyMy4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();</script>
    <script src=""
</body>

</html>