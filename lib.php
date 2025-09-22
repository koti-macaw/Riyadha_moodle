<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * RemUI Kids theme functions
 *
 * @package    theme_remui_kids
 * @copyright  2025 Kodeit
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Get SCSS to prepend.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_remui_kids_get_pre_scss($theme) {
    $scss = '';
    // Kids-friendly color overrides
    $scss .= '
        // Override parent theme colors with kids-friendly palette
        $primary: #FF6B35 !default;        // Bright Orange
        $secondary: #4ECDC4 !default;      // Teal
        $success: #96CEB4 !default;        // Soft Green
        $info: #45B7D1 !default;           // Sky Blue
        $warning: #FFEAA7 !default;        // Light Yellow
        $danger: #DDA0DD !default;         // Light Purple
        
        // Using default RemUI fonts (no custom typography overrides)
        
        // Rounded corners for playful look
        $border-radius: 1rem;
        $border-radius-lg: 1.5rem;
        $border-radius-sm: 0.5rem;
    ';
    return $scss;
}

/**
 * Inject additional SCSS.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_remui_kids_get_extra_scss($theme) {
    $content = '';
    // Add our custom kids-friendly styles
    $content .= file_get_contents($theme->dir . '/scss/post.scss');
    return $content;
}

/**
 * Returns the main SCSS content.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_remui_kids_get_main_scss_content($theme) {
    global $CFG;

    $scss = '';
    $filename = !empty($theme->settings->preset) ? $theme->settings->preset : null;
    $fs = get_file_storage();

    $context = context_system::instance();
    $scss .= file_get_contents($theme->dir . '/scss/preset/default.scss');

    if ($filename && ($filename !== 'default.scss')) {
        $presetfile = $fs->get_file($context->id, 'theme_remui_kids', 'preset', 0, '/', $filename);
        if ($presetfile) {
            $scss .= $presetfile->get_content();
        } else {
            // Safety fallback - maybe the preset is on the file system.
            $filename = $theme->dir . '/scss/preset/' . $filename;
            if (file_exists($filename)) {
                $scss .= file_get_contents($filename);
            }
        }
    }

    // Prepend variables first.
    $scss = theme_remui_kids_get_pre_scss($theme) . $scss;
    return $scss;
}

/**
 * Serves any files associated with the theme settings.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function theme_remui_kids_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = array()) {
    if ($context->contextlevel == CONTEXT_SYSTEM && ($filearea === 'logo' || $filearea === 'backgroundimage')) {
        $theme = theme_config::load('remui_kids');
        // By default, theme files must be cache-able by both browsers and proxies.
        if (!array_key_exists('cacheability', $options)) {
            $options['cacheability'] = 'public';
        }
        return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);
    } else {
        send_file_not_found();
    }
}

/**
 * Get course sections data for professional card display
 *
 * @param object $course The course object
 * @return array Array of section data
 */
function theme_remui_kids_get_course_sections_data($course) {
    global $CFG, $USER;
    
    require_once($CFG->dirroot . '/course/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria.php');
    
    $modinfo = get_fast_modinfo($course);
    $sections = $modinfo->get_section_info_all();
    $completion = new \completion_info($course);
    
    $sections_data = [];
    
    foreach ($sections as $section) {
        if ($section->section == 0) {
            // Skip the general section (section 0) as it's usually announcements
            continue;
        }
        
        $section_data = [
            'id' => $section->id,
            'section' => $section->section,
            'name' => get_section_name($course, $section),
            'summary' => $section->summary,
            'visible' => $section->visible,
            'available' => $section->available,
            'uservisible' => $section->uservisible,
            'activities' => [],
            'progress' => 0,
            'total_activities' => 0,
            'completed_activities' => 0,
            'has_started' => false,
            'is_completed' => false
        ];
        
        // Get activities in this section
        if (isset($modinfo->sections[$section->section])) {
            foreach ($modinfo->sections[$section->section] as $cmid) {
                $cm = $modinfo->cms[$cmid];
                if ($cm->uservisible) {
                    $section_data['total_activities']++;
                    
                    // Check completion if enabled
                    if ($completion->is_enabled($cm)) {
                        $completiondata = $completion->get_data($cm, false, $USER->id);
                        if ($completiondata->completionstate == COMPLETION_COMPLETE || 
                            $completiondata->completionstate == COMPLETION_COMPLETE_PASS) {
                            $section_data['completed_activities']++;
                        }
                        
                        // Check if user has started this activity
                        if ($completiondata->timestarted > 0) {
                            $section_data['has_started'] = true;
                        }
                    }
                    
                    $section_data['activities'][] = [
                        'id' => $cm->id,
                        'name' => $cm->name,
                        'modname' => $cm->modname,
                        'url' => $cm->url,
                        'icon' => $cm->get_icon_url(),
                        'completion' => $completion->is_enabled($cm) ? $completion->get_data($cm, false, $USER->id)->completionstate : null
                    ];
                }
            }
        }
        
        // Calculate progress percentage
        if ($section_data['total_activities'] > 0) {
            $section_data['progress'] = round(($section_data['completed_activities'] / $section_data['total_activities']) * 100);
        }
        
        // Determine if section is completed
        $section_data['is_completed'] = ($section_data['progress'] == 100 && $section_data['total_activities'] > 0);
        
        // Add professional card data
        $section_data['section_image'] = theme_remui_kids_get_section_image($section->section);
        $section_data['url'] = new moodle_url('/course/view.php', ['id' => $course->id, 'section' => $section->section]);
        
        $sections_data[] = $section_data;
    }
    
    return $sections_data;
}

/**
 * Get enrollment count for course
 *
 * @param object $course The course object
 * @return int Enrollment count
 */
function theme_remui_kids_get_enrollment_count($course) {
    global $DB;
    
    try {
        $count = $DB->count_records('user_enrolments', ['enrolid' => $course->id]);
        return max(1, $count); // Minimum 1 for display
    } catch (Exception $e) {
        return 25; // Default fallback
    }
}

/**
 * Get default section image
 *
 * @param int $sectionnum Section number
 * @return string Image URL
 */
function theme_remui_kids_get_section_image($sectionnum) {
    global $CFG;
    
    // Default course section images - you can customize these
    $default_images = [
        1 => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=400&h=200&fit=crop&crop=center',
        2 => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=200&fit=crop&crop=center',
        3 => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=400&h=200&fit=crop&crop=center',
        4 => 'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=400&h=200&fit=crop&crop=center',
        5 => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=400&h=200&fit=crop&crop=center',
        6 => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=200&fit=crop&crop=center',
    ];
    
    $index = (($sectionnum - 1) % 6) + 1;
    return $default_images[$index];
}

/**
 * Get activities for a specific section
 *
 * @param object $course The course object
 * @param int $sectionnum Section number
 * @return array Array of activity data
 */
function theme_remui_kids_get_section_activities($course, $sectionnum) {
    global $CFG, $USER;
    
    require_once($CFG->dirroot . '/course/lib.php');
    require_once($CFG->dirroot . '/completion/criteria/completion_criteria.php');
    
    $modinfo = get_fast_modinfo($course);
    $section = $modinfo->get_section_info($sectionnum);
    $completion = new \completion_info($course);
    
    $activities = [];
    
    if (isset($modinfo->sections[$sectionnum])) {
        foreach ($modinfo->sections[$sectionnum] as $cmid) {
            $cm = $modinfo->cms[$cmid];
            if ($cm->uservisible) {
                $activity = [
                    'id' => $cm->id,
                    'name' => $cm->name,
                    'modname' => $cm->modname,
                    'url' => $cm->url,
                    'icon' => $cm->get_icon_url(),
                    'activity_image' => theme_remui_kids_get_activity_image($cm->modname),
                    'description' => $cm->content ?? 'Complete this activity to progress in your learning.',
                    'completion' => null,
                    'is_completed' => false,
                    'has_started' => false,
                    'start_date' => $cm->availablefrom ? date('M d, Y', $cm->availablefrom) : 'Available Now',
                    'end_date' => $cm->availableuntil ? date('M d, Y', $cm->availableuntil) : 'No Deadline'
                ];
                
                // Check completion if enabled
                if ($completion->is_enabled($cm)) {
                    $completiondata = $completion->get_data($cm, false, $USER->id);
                    $activity['completion'] = $completiondata->completionstate;
                    
                    if ($completiondata->completionstate == COMPLETION_COMPLETE || 
                        $completiondata->completionstate == COMPLETION_COMPLETE_PASS) {
                        $activity['is_completed'] = true;
                    }
                    
                    if ($completiondata->timestarted > 0) {
                        $activity['has_started'] = true;
                    }
                }
                
                $activities[] = $activity;
            }
        }
    }
    
    return [
        'section' => $section,
        'section_name' => get_section_name($course, $section),
        'section_summary' => $section->summary,
        'activities' => $activities
    ];
}

/**
 * Get default activity image based on activity type
 *
 * @param string $modname Activity module name
 * @return string Image URL
 */
function theme_remui_kids_get_activity_image($modname) {
    $activity_images = [
        'assign' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'quiz' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'page' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'scorm' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'forum' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'url' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'book' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'lesson' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'workshop' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
        'choice' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
    ];
    
    return $activity_images[$modname] ?? $activity_images['page']; // Default to page image
}

/**
 * Get professional course store data
 *
 * @param object $course The course object
 * @return array Professional course store data
 */
function theme_remui_kids_get_professional_course_data($course) {
    global $CFG, $USER;
    
    $modinfo = get_fast_modinfo($course);
    $completion = new \completion_info($course);
    
    // Calculate overall course progress
    $total_activities = 0;
    $completed_activities = 0;
    $total_sections = 0;
    $completed_sections = 0;
    
    foreach ($modinfo->get_section_info_all() as $section) {
        if ($section->section == 0) continue;
        if (!$section->uservisible) continue;
        
        $total_sections++;
        $section_completed = true;
        
        if (isset($modinfo->sections[$section->section])) {
            foreach ($modinfo->sections[$section->section] as $cmid) {
                $cm = $modinfo->cms[$cmid];
                if ($cm->uservisible) {
                    $total_activities++;
                    
                    if ($completion->is_enabled($cm)) {
                        $completiondata = $completion->get_data($cm, false, $USER->id);
                        if ($completiondata->completionstate == COMPLETION_COMPLETE || 
                            $completiondata->completionstate == COMPLETION_COMPLETE_PASS) {
                            $completed_activities++;
                        } else {
                            $section_completed = false;
                        }
                    }
                }
            }
        }
        
        if ($section_completed && $total_activities > 0) {
            $completed_sections++;
        }
    }
    
    $course_progress = $total_activities > 0 ? round(($completed_activities / $total_activities) * 100) : 0;
    
    return [
        'course' => $course,
        'total_sections' => $total_sections,
        'completed_sections' => $completed_sections,
        'total_activities' => $total_activities,
        'completed_activities' => $completed_activities,
        'progress_percentage' => $course_progress,
        'is_completed' => $course_progress == 100,
        'estimated_time' => theme_remui_kids_estimate_course_time($course),
        'difficulty_level' => theme_remui_kids_get_difficulty_level($course),
        'course_rating' => theme_remui_kids_get_course_rating($course),
        'enrollment_date' => theme_remui_kids_get_enrollment_date($course),
        'last_accessed' => theme_remui_kids_get_last_accessed($course),
        'enrollment_count' => theme_remui_kids_get_enrollment_count($course),
        'learning_streak' => theme_remui_kids_get_learning_streak($course),
        'study_time' => theme_remui_kids_get_total_study_time($course),
        'achievements_earned' => theme_remui_kids_get_achievements_count($course),
        'skill_level_1' => true,
        'skill_level_2' => true,
        'skill_level_3' => true,
        'skill_level_4' => false,
        'skill_level_5' => false,
        'rating_stars' => [
            ['earned' => true],
            ['earned' => true],
            ['earned' => true],
            ['earned' => true],
            ['earned' => true]
        ],
        'recent_learners' => [
            ['avatar_color' => 'linear-gradient(135deg, #3b82f6, #1d4ed8)'],
            ['avatar_color' => 'linear-gradient(135deg, #10b981, #059669)'],
            ['avatar_color' => 'linear-gradient(135deg, #f59e0b, #d97706)']
        ],
        'more_learners_count' => max(0, theme_remui_kids_get_enrollment_count($course) - 3),
        'achievements' => [
            ['icon' => 'medal', 'earned' => $completed_sections >= 1],
            ['icon' => 'star', 'earned' => $completed_sections >= 2],
            ['icon' => 'trophy', 'earned' => $completed_sections >= 3],
            ['icon' => 'lock', 'earned' => $completed_sections >= 4]
        ]
    ];
}

/**
 * Get professional section store data
 *
 * @param object $course The course object
 * @param int $sectionnum Section number
 * @return array Professional section store data
 */
function theme_remui_kids_get_professional_section_data($course, $sectionnum) {
    global $CFG, $USER;
    
    $modinfo = get_fast_modinfo($course);
    $section = $modinfo->get_section_info($sectionnum);
    $completion = new \completion_info($course);
    
    $activities_data = [];
    $total_activities = 0;
    $completed_activities = 0;
    
    if (isset($modinfo->sections[$sectionnum])) {
        foreach ($modinfo->sections[$sectionnum] as $cmid) {
            $cm = $modinfo->cms[$cmid];
            if ($cm->uservisible) {
                $total_activities++;
                
                $activity_data = [
                    'id' => $cm->id,
                    'name' => $cm->name,
                    'modname' => $cm->modname,
                    'url' => $cm->url,
                    'icon' => $cm->get_icon_url(),
                    'activity_image' => theme_remui_kids_get_activity_image($cm->modname),
                    'description' => $cm->content ?? 'Complete this activity to progress in your learning.',
                    'completion' => null,
                    'is_completed' => false,
                    'has_started' => false,
                    'start_date' => $cm->availablefrom ? date('M d, Y', $cm->availablefrom) : 'Available Now',
                    'end_date' => $cm->availableuntil ? date('M d, Y', $cm->availableuntil) : 'No Deadline',
                    'estimated_time' => theme_remui_kids_estimate_activity_time($cm),
                    'difficulty' => theme_remui_kids_get_activity_difficulty($cm),
                    'points' => theme_remui_kids_get_activity_points($cm),
                    'badges' => theme_remui_kids_get_activity_badges($cm)
                ];
                
                // Check completion if enabled
                if ($completion->is_enabled($cm)) {
                    $completiondata = $completion->get_data($cm, false, $USER->id);
                    $activity_data['completion'] = $completiondata->completionstate;
                    
                    if ($completiondata->completionstate == COMPLETION_COMPLETE || 
                        $completiondata->completionstate == COMPLETION_COMPLETE_PASS) {
                        $activity_data['is_completed'] = true;
                        $completed_activities++;
                    }
                    
                    if ($completiondata->timestarted > 0) {
                        $activity_data['has_started'] = true;
                    }
                }
                
                $activities_data[] = $activity_data;
            }
        }
    }
    
    $section_progress = $total_activities > 0 ? round(($completed_activities / $total_activities) * 100) : 0;
    
    return [
        'section' => $section,
        'section_name' => get_section_name($course, $section),
        'section_summary' => $section->summary,
        'section_number' => $sectionnum,
        'activities' => $activities_data,
        'total_activities' => $total_activities,
        'completed_activities' => $completed_activities,
        'progress_percentage' => $section_progress,
        'is_completed' => $section_progress == 100 && $total_activities > 0,
        'estimated_time' => theme_remui_kids_estimate_section_time($activities_data),
        'difficulty_level' => theme_remui_kids_get_section_difficulty($activities_data),
        'section_image' => theme_remui_kids_get_section_image($sectionnum),
        'next_section_url' => theme_remui_kids_get_next_section_url($course, $sectionnum),
        'previous_section_url' => theme_remui_kids_get_previous_section_url($course, $sectionnum)
    ];
}

/**
 * Get course statistics
 *
 * @param object $course The course object
 * @return array Course statistics
 */
function theme_remui_kids_get_course_statistics($course) {
    global $CFG, $USER;
    
    $modinfo = get_fast_modinfo($course);
    $completion = new \completion_info($course);
    
    $stats = [
        'total_sections' => 0,
        'completed_sections' => 0,
        'total_activities' => 0,
        'completed_activities' => 0,
        'total_assignments' => 0,
        'completed_assignments' => 0,
        'total_quizzes' => 0,
        'completed_quizzes' => 0,
        'total_resources' => 0,
        'completed_resources' => 0,
        'streak_days' => theme_remui_kids_get_learning_streak($course),
        'study_time' => theme_remui_kids_get_total_study_time($course),
        'achievements_earned' => theme_remui_kids_get_achievements_count($course)
    ];
    
    foreach ($modinfo->get_section_info_all() as $section) {
        if ($section->section == 0) continue;
        if (!$section->uservisible) continue;
        
        $stats['total_sections']++;
        $section_completed = true;
        
        if (isset($modinfo->sections[$section->section])) {
            foreach ($modinfo->sections[$section->section] as $cmid) {
                $cm = $modinfo->cms[$cmid];
                if ($cm->uservisible) {
                    $stats['total_activities']++;
                    
                    // Count by activity type
                    switch ($cm->modname) {
                        case 'assign':
                            $stats['total_assignments']++;
                            break;
                        case 'quiz':
                            $stats['total_quizzes']++;
                            break;
                        default:
                            $stats['total_resources']++;
                            break;
                    }
                    
                    if ($completion->is_enabled($cm)) {
                        $completiondata = $completion->get_data($cm, false, $USER->id);
                        if ($completiondata->completionstate == COMPLETION_COMPLETE || 
                            $completiondata->completionstate == COMPLETION_COMPLETE_PASS) {
                            $stats['completed_activities']++;
                            
                            // Count completed by type
                            switch ($cm->modname) {
                                case 'assign':
                                    $stats['completed_assignments']++;
                                    break;
                                case 'quiz':
                                    $stats['completed_quizzes']++;
                                    break;
                                default:
                                    $stats['completed_resources']++;
                                    break;
                            }
                        } else {
                            $section_completed = false;
                        }
                    }
                }
            }
        }
        
        if ($section_completed && $stats['total_activities'] > 0) {
            $stats['completed_sections']++;
        }
    }
    
    return $stats;
}

/**
 * Get featured sections
 *
 * @param object $course The course object
 * @return array Featured sections data
 */
function theme_remui_kids_get_featured_sections($course) {
    $sections_data = theme_remui_kids_get_course_sections_data($course);
    
    // Sort by progress and take top 3
    usort($sections_data, function($a, $b) {
        return $b['progress'] - $a['progress'];
    });
    
    return array_slice($sections_data, 0, 3);
}

/**
 * Get recent activities
 *
 * @param object $course The course object
 * @return array Recent activities data
 */
function theme_remui_kids_get_recent_activities($course) {
    global $CFG, $USER;
    
    $modinfo = get_fast_modinfo($course);
    $recent_activities = [];
    
    foreach ($modinfo->get_section_info_all() as $section) {
        if ($section->section == 0) continue;
        
        if (isset($modinfo->sections[$section->section])) {
            foreach ($modinfo->sections[$section->section] as $cmid) {
                $cm = $modinfo->cms[$cmid];
                if ($cm->uservisible) {
                    $recent_activities[] = [
                        'id' => $cm->id,
                        'name' => $cm->name,
                        'modname' => $cm->modname,
                        'url' => $cm->url,
                        'icon' => $cm->get_icon_url(),
                        'section_name' => get_section_name($course, $section),
                        'section_number' => $section->section
                    ];
                }
            }
        }
    }
    
    // Sort by section number and take first 6
    usort($recent_activities, function($a, $b) {
        return $a['section_number'] - $b['section_number'];
    });
    
    return array_slice($recent_activities, 0, 6);
}

/**
 * Get learning path
 *
 * @param object $course The course object
 * @return array Learning path data
 */
function theme_remui_kids_get_learning_path($course) {
    $sections_data = theme_remui_kids_get_course_sections_data($course);
    
    $learning_path = [];
    foreach ($sections_data as $section) {
        $learning_path[] = [
            'section_number' => $section['section'],
            'section_name' => $section['name'],
            'progress' => $section['progress'],
            'is_completed' => $section['is_completed'],
            'url' => $section['url']
        ];
    }
    
    return $learning_path;
}

/**
 * Get recommendations
 *
 * @param object $course The course object
 * @return array Recommendations data
 */
function theme_remui_kids_get_recommendations($course) {
    return [
        [
            'title' => 'Complete Daily Quizzes',
            'description' => 'Take quizzes regularly to reinforce your learning',
            'icon' => 'fa-question-circle',
            'priority' => 'high'
        ],
        [
            'title' => 'Review Assignments',
            'description' => 'Check your assignment feedback and improve',
            'icon' => 'fa-file-text',
            'priority' => 'medium'
        ],
        [
            'title' => 'Join Discussions',
            'description' => 'Participate in forum discussions with peers',
            'icon' => 'fa-comments',
            'priority' => 'low'
        ]
    ];
}

/**
 * Get course progress data
 *
 * @param object $course The course object
 * @return array Course progress data
 */
function theme_remui_kids_get_course_progress_data($course) {
    $course_data = theme_remui_kids_get_professional_course_data($course);
    
    return [
        'overall_progress' => $course_data['progress_percentage'],
        'sections_completed' => $course_data['completed_sections'],
        'total_sections' => $course_data['total_sections'],
        'activities_completed' => $course_data['completed_activities'],
        'total_activities' => $course_data['total_activities'],
        'is_completed' => $course_data['is_completed']
    ];
}

/**
 * Get achievements data
 *
 * @param object $course The course object
 * @return array Achievements data
 */
function theme_remui_kids_get_achievements_data($course) {
    global $CFG, $USER;
    
    $modinfo = get_fast_modinfo($course);
    $completion = new \completion_info($course);
    
    // Calculate progress directly to avoid circular calls
    $completed_sections = 0;
    $total_sections = 0;
    
    foreach ($modinfo->get_section_info_all() as $section) {
        if ($section->section == 0) continue;
        if (!$section->uservisible) continue;
        
        $total_sections++;
        $section_completed = true;
        
        if (isset($modinfo->sections[$section->section])) {
            foreach ($modinfo->sections[$section->section] as $cmid) {
                $cm = $modinfo->cms[$cmid];
                if ($cm->uservisible) {
                    if ($completion->is_enabled($cm)) {
                        $completiondata = $completion->get_data($cm, false, $USER->id);
                        if (!($completiondata->completionstate == COMPLETION_COMPLETE || 
                              $completiondata->completionstate == COMPLETION_COMPLETE_PASS)) {
                            $section_completed = false;
                        }
                    }
                }
            }
        }
        
        if ($section_completed) {
            $completed_sections++;
        }
    }
    
    $achievements = [];
    
    // First section completed
    if ($completed_sections >= 1) {
        $achievements[] = [
            'title' => 'Getting Started',
            'description' => 'Completed your first section',
            'icon' => 'fa-star',
            'earned' => true
        ];
    }
    
    // Half course completed
    if ($completed_sections >= ($total_sections / 2)) {
        $achievements[] = [
            'title' => 'Halfway There',
            'description' => 'Completed half of the course',
            'icon' => 'fa-trophy',
            'earned' => true
        ];
    }
    
    // Course completed
    if ($completed_sections == $total_sections && $total_sections > 0) {
        $achievements[] = [
            'title' => 'Course Master',
            'description' => 'Completed the entire course',
            'icon' => 'fa-medal',
            'earned' => true
        ];
    }
    
    // Learning streak (hardcoded for now to avoid circular calls)
    if (5 >= 7) {
        $achievements[] = [
            'title' => 'Consistent Learner',
            'description' => '7-day learning streak',
            'icon' => 'fa-fire',
            'earned' => true
        ];
    }
    
    return $achievements;
}

// Helper functions for professional store features

function theme_remui_kids_estimate_course_time($course) {
    // Estimate based on course content - you can customize this logic
    return '4-6 weeks';
}

function theme_remui_kids_get_difficulty_level($course) {
    // Determine difficulty based on course content - you can customize this logic
    return 'Intermediate';
}

function theme_remui_kids_get_course_rating($course) {
    // Get course rating - you can customize this logic
    return '4.8';
}

function theme_remui_kids_get_enrollment_date($course) {
    global $USER;
    // Get user enrollment date - you can customize this logic
    return date('M d, Y');
}

function theme_remui_kids_get_last_accessed($course) {
    global $USER;
    // Get last accessed date - you can customize this logic
    return 'Today';
}

function theme_remui_kids_estimate_activity_time($cm) {
    // Estimate activity time based on type
    $time_estimates = [
        'quiz' => '15-20 minutes',
        'assign' => '30-45 minutes',
        'forum' => '10-15 minutes',
        'page' => '5-10 minutes',
        'book' => '20-30 minutes'
    ];
    
    return $time_estimates[$cm->modname] ?? '10-15 minutes';
}

function theme_remui_kids_get_activity_difficulty($cm) {
    // Determine activity difficulty
    $difficulties = [
        'quiz' => 'Medium',
        'assign' => 'Hard',
        'forum' => 'Easy',
        'page' => 'Easy',
        'book' => 'Medium'
    ];
    
    return $difficulties[$cm->modname] ?? 'Medium';
}

function theme_remui_kids_get_activity_points($cm) {
    // Get activity points
    $points = [
        'quiz' => 50,
        'assign' => 100,
        'forum' => 25,
        'page' => 10,
        'book' => 30
    ];
    
    return $points[$cm->modname] ?? 20;
}

function theme_remui_kids_get_activity_badges($cm) {
    // Get activity badges
    return [
        [
            'name' => 'Completion Badge',
            'icon' => 'fa-check-circle',
            'color' => '#28a745'
        ]
    ];
}

function theme_remui_kids_estimate_section_time($activities) {
    $total_minutes = 0;
    foreach ($activities as $activity) {
        $time_str = $activity['estimated_time'];
        if (preg_match('/(\d+)-(\d+)/', $time_str, $matches)) {
            $total_minutes += ($matches[1] + $matches[2]) / 2;
        }
    }
    
    $hours = floor($total_minutes / 60);
    $minutes = $total_minutes % 60;
    
    if ($hours > 0) {
        return $hours . 'h ' . $minutes . 'm';
    }
    return $minutes . ' minutes';
}

function theme_remui_kids_get_section_difficulty($activities) {
    $difficulties = ['Easy' => 0, 'Medium' => 0, 'Hard' => 0];
    
    foreach ($activities as $activity) {
        $difficulties[$activity['difficulty']]++;
    }
    
    return array_keys($difficulties, max($difficulties))[0];
}

function theme_remui_kids_get_next_section_url($course, $current_section) {
    $modinfo = get_fast_modinfo($course);
    $sections = $modinfo->get_section_info_all();
    
    foreach ($sections as $section) {
        if ($section->section > $current_section && $section->uservisible) {
            return new moodle_url('/course/view.php', ['id' => $course->id, 'section' => $section->section]);
        }
    }
    
    return null;
}

function theme_remui_kids_get_previous_section_url($course, $current_section) {
    $modinfo = get_fast_modinfo($course);
    $sections = $modinfo->get_section_info_all();
    
    $previous_section = null;
    foreach ($sections as $section) {
        if ($section->section < $current_section && $section->uservisible) {
            $previous_section = $section;
        }
    }
    
    if ($previous_section) {
        return new moodle_url('/course/view.php', ['id' => $course->id, 'section' => $previous_section->section]);
    }
    
    return null;
}

function theme_remui_kids_get_learning_streak($course) {
    // Get learning streak - you can customize this logic
    return 5;
}

function theme_remui_kids_get_total_study_time($course) {
    // Get total study time - you can customize this logic
    return '12 hours 30 minutes';
}

function theme_remui_kids_get_achievements_count($course) {
    global $CFG, $USER;
    
    $modinfo = get_fast_modinfo($course);
    $completion = new \completion_info($course);
    
    // Calculate achievements count directly without calling get_achievements_data
    $completed_sections = 0;
    $total_sections = 0;
    
    foreach ($modinfo->get_section_info_all() as $section) {
        if ($section->section == 0) continue;
        if (!$section->uservisible) continue;
        
        $total_sections++;
        $section_completed = true;
        
        if (isset($modinfo->sections[$section->section])) {
            foreach ($modinfo->sections[$section->section] as $cmid) {
                $cm = $modinfo->cms[$cmid];
                if ($cm->uservisible) {
                    if ($completion->is_enabled($cm)) {
                        $completiondata = $completion->get_data($cm, false, $USER->id);
                        if (!($completiondata->completionstate == COMPLETION_COMPLETE || 
                              $completiondata->completionstate == COMPLETION_COMPLETE_PASS)) {
                            $section_completed = false;
                        }
                    }
                }
            }
        }
        
        if ($section_completed) {
            $completed_sections++;
        }
    }
    
    $achievements_count = 0;
    
    // Count achievements based on progress
    if ($completed_sections >= 1) $achievements_count++;
    if ($completed_sections >= ($total_sections / 2)) $achievements_count++;
    if ($completed_sections == $total_sections && $total_sections > 0) $achievements_count++;
    if (5 >= 7) $achievements_count++; // Learning streak check
    
    return $achievements_count;
}

/**
 * Add global sidebar to all pages
 *
 * @param moodle_page $page The page object
 */
function theme_remui_kids_add_global_sidebar_to_page($page) {
    global $CFG;
    
    // Only add sidebar for logged-in users
    if (!isloggedin()) {
        return;
    }
    
    // Include global sidebar functions
    require_once($CFG->dirroot . '/theme/remui_kids/navigation/global_sidebar.php');
    
    // Add CSS and JS for global sidebar
    $page->requires->css('/theme/remui_kids/navigation/scss/global_sidebar.css');
    $page->requires->js_call_amd('theme_remui_kids/global_sidebar', 'init');
    
    // Add global sidebar HTML to page
    $sidebar_html = theme_remui_kids_render_global_sidebar();
    
    // Add sidebar to page footer
    $page->requires->js_init_code('
        $(document).ready(function() {
            $("body").prepend("' . addslashes($sidebar_html) . '");
        });
    ');
}