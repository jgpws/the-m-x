<?php

/**
 * Global colors for the Block Editor
 *
 * @package The_M.X.
 * @since   1.4
 */
function the_mx_theme_json_palette_switcher($theme_json)
{
    // Define swappable variations for primary and accent colors
    $color_schemes = [

    // Default- Brown
    'default' => [
      'primary_light' => [
        'name' => __('Primary Light Brown', 'the-m-x'),
      ],
      'primary' => [
        'name' => __('Primary Brown', 'the-m-x'),
      ],
      'primary_dark' => [
        'name' => __('Primary Dark Brown', 'the-m-x'),
      ],
      'primary_darker' => [
        'name' => __('Primary Darker Brown', 'the-m-x'),
      ],
      'accent' => [
        'name' => __('Accent Amber', 'the-m-x'),
      ],
      'accent_dark' => [
        'name' => __('Accent Dark Amber', 'the-m-x'),
      ],
      'accent_darker' => [
        'name' => __('Accent Darker Amber', 'the-m-x'),
      ],
      'text_contrast' => [
        'name' => __('Text (Contrast)', 'the-m-x'),
        'color' => 'rgb(255 255 255 / 0.87)'
      ],
      'text_contrast_medium' => [
        'name' => __('Text Medium (Contrast)', 'the-m-x'),
        'color' => 'rgb(255 255 255 / 0.7)'
      ],
      'text_contrast_faded' => [
        'name' => __('Text Faded (Contrast)', 'the-m-x'),
        'color' => 'rgb(255 255 255 / 0.54)'
      ],
      'text_contrast_light' => [
        'name' => __('Text Light (Contrast)', 'the-m-x'),
        'color' => 'rgb(255 255 255 / 0.4)'
      ],
      // Translucent Gradient
      // Gradient is set at 0.0 because it shows on hover
      // See css/source/block-editor/gutenberg-color-overrides.css
      'gradients' => [
        'translucent-primary-start' => 'rgb(121 85 72 / 0.0)',
        'translucent-primary-end' => 'rgb(93 64 55 / 0.0)',
        'translucent-accent-start' => 'rgb(255 193 7 / 0.0)',
        'translucent-accent-end' => 'rgb(255 160 0 / 0.0)'
      ]
    ],

    // Blue Gray
    'blue_gray' => [
      'primary_light' => [
        'name' => __('Primary Light Blue Gray', 'the-m-x'),
      ],
      'primary' => [
        'name' => __('Primary Blue Gray', 'the-m-x'),
      ],
      'primary_dark' => [
        'name' => __('Primary Dark Blue Gray', 'the-m-x'),
      ],
      'primary_darker' => [
        'name' => __('Primary Darker Blue Gray', 'the-m-x'),
      ],
      'accent' => [
        'name' => __('Accent Brown', 'the-m-x'),
      ],
      'accent_dark' => [
        'name' => __('Accent Dark Brown', 'the-m-x'),
      ],
      'accent_darker' => [
        'name' => __('Accent Darker Brown', 'the-m-x'),
      ],
      'gradients' => [
        'translucent-primary-start' => 'rgb(96 125 139 / 0.0)',
        'translucent-primary-end' => 'rgb(69 90 100 / 0.5)',
        'translucent-accent-start' => 'rgb(121 85 72 / 0.0)',
        'translucent-accent-end' => 'rgb(93 64 55 / 0.54)'
      ]
    ],

    // Deep Purple
    'deep_purple' => [
      'primary_light' => [
        'name' => __('Primary Light Deep Purple', 'the-m-x'),
      ],
      'primary' => [
        'name' => __('Primary Deep Purple', 'the-m-x'),
      ],
      'primary_dark' => [
        'name' => __('Primary Dark Deep Purple', 'the-m-x'),
      ],
      'primary_darker' => [
        'name' => __('Primary Darker Deep Purple', 'the-m-x'),
      ],
      'accent' => [
        'name' => __('Accent Lime', 'the-m-x'),
      ],
      'accent_dark' => [
        'name' => __('Accent Dark Lime', 'the-m-x'),
      ],
      'accent_darker' => [
        'name' => __('Accent Darker Lime', 'the-m-x'),
      ],
      'gradients' => [
        'translucent-primary-start' => 'rgb(99 58 183 / 0.0)',
        'translucent-primary-end' => 'rgb(81 45 168 / 0.0)',
        'translucent-accent-start' => 'rgb(205 220 57 / 0.0)',
        'translucent-accent-end' => 'rgb(175 180 43 / 0.0)'
      ]
    ],

    // Black
    'black' => [
      'primary_light' => [
        'name' => __('Primary Light Gray', 'the-m-x'),
      ],
      'primary' => [
        'name' => __('Primary Dark Gray', 'the-m-x'),
      ],
      'primary_dark' => [
        'name' => __('Primary Almost Black', 'the-m-x'),
      ],
      'primary_darker' => [
        'name' => __('Primary Black', 'the-m-x'),
      ],
      'accent' => [
        'name' => __('Accent White', 'the-m-x'),
      ],
      'accent_dark' => [
        'name' => __('Accent Pale Gray', 'the-m-x'),
      ],
      'accent_darker' => [
        'name' => __('Accent Light Gray', 'the-m-x'),
      ],
      'gradients' => [
        'translucent-primary-start' => 'rgb(66 66 66 / 0.0)',
        'translucent-primary-end' => 'rgb(33 33 33 / 0.0)',
        'translucent-accent-start' => 'rgb(250 250 250 / 0.0)',
        'translucent-accent-end' => 'rgb(189 189 189 / 0.0)'
      ]
    ],

    // Pale Orange
    'pale_orange' => [
      'primary' => [
        'name' => __('Primary Pale Orange', 'the-m-x'),
      ],
      'primary_dark' => [
        'name' => __('Primary Light Orange', 'the-m-x'),
      ],
      'accent' => [
        'name' => __('Accent Teal', 'the-m-x'),
      ],
      'accent_dark' => [
        'name' => __('Accent Dark Teal', 'the-m-x'),
      ],
      'accent_darker' => [
        'name' => __('Accent Darker Teal', 'the-m-x'),
      ],
      'gradients' => [
        'translucent-primary-start' => 'rgb(255 224 178 / 0.0)',
        'translucent-primary-end' => 'rgb(255 183 77 / 0.0)',
        'translucent-accent-start' => 'rgb(0 150 136 / 0.0)',
        'translucent-accent-end' => 'rgb(0 121 107 / 0.0)'
      ]
    ],

    // White
    'white' => [
      'primary' => [
        'name' => __('Primary White', 'the-m-x'),
      ],
      'primary_dark' => [
        'name' => __('Primary Almost White', 'the-m-x'),
      ],

      'primary_darker' => [
        'name' => __('Primary White Smoke', 'the-m-x'),
      ],
      'accent' => [
        'name' => __('Gray62', 'the-m-x'),
      ],
      'accent_dark' => [
        'name' => __('Gray38', 'the-m-x'),
      ],
      'accent_darker' => [
        'name' => __('Gray14', 'the-m-x'),
      ],
      'gradients' => [
        'translucent-primary-start' => 'rgb(255 255 255 / 0.0)',
        'translucent-primary-end' => 'rgb(250 250 250 / 0.0)',
        'translucent-accent-start' => 'rgb(158 158 158 / 0.0)',
        'translucent-accent-end' => 'rgb(97 97 97 / 0.0)'
      ]
    ],
    'custom' => [
      'primary_light' => [
        'name' => __('Primary Light', 'the-m-x'),
      ],
      'primary' => [
        'name' => __('Primary', 'the-m-x'),
      ],
      'primary_dark' => [
        'name' => __('Primary Dark', 'the-m-x'),
      ],
      'primary_darker' => [
        'name' => __('Primary Darker', 'the-m-x'),
      ],
      'accent' => [
        'name' => __('Accent', 'the-m-x'),
      ],
      'accent_dark' => [
        'name' => __('Accent Dark', 'the-m-x'),
      ],
      'accent_darker' => [
        'name' => __('Accent Darker', 'the-m-x'),
      ],
    ],
    ];

    // Fetch the active choice from the existing Customizer setting
    $active_setting = get_theme_mod('the_mx_color_scheme', 'default');
    $selected_scheme = isset($color_schemes[$active_setting]) ? $color_schemes[$active_setting] : $color_schemes['default'];

    // Rebuild the theme.json palette dynamically
    $dynamic_data = [
    'version' => 3,
    'settings' => [
      'color' => [
        'palette' => [
          [
            'slug' => 'base',
            'name' => __('Base', 'the-m-x'),
            'color' => '#ffffff'
          ],

          // Dynamic Swappable Colors
          [
            'slug' => 'primary-200',
            'name' => $selected_scheme['primary_light']['name'],
            'color' => get_theme_mod('the_mx_primary_4', '#bcaaa4')
          ],
          [
            'slug' => 'primary-500',
            'name' => $selected_scheme['primary']['name'],
            'color' => get_theme_mod('the_mx_primary_1', '#795548')
          ],
          [
            'slug' => 'primary-700',
            'name' => $selected_scheme['primary_dark']['name'],
            'color' => get_theme_mod('the_mx_primary_2', '#5d4037')
          ],
          [
            'slug' => 'primary-900',
            'name' => $selected_scheme['primary_darker']['name'],
            'color' => get_theme_mod('the_mx_primary_3', '#3e2723')
          ],
          [
            'slug' => 'accent-500',
            'name' => $selected_scheme['accent']['name'],
            'color' => get_theme_mod('the_mx_accent_1', '#ffc107')
          ],
          [
            'slug' => 'accent-700',
            'name' => $selected_scheme['accent_dark']['name'],
            'color' => get_theme_mod('the_mx_accent_2', '#ffa000')
          ],
          [
            'slug' => 'accent-900',
            'name' => $selected_scheme['accent_darker']['name'],
            'color' => get_theme_mod('the_mx_accent_3', '#ff6f00')
          ],
          [
            'slug' => 'text-standard',
            'name' => __('Text', 'the-m-x'),
            'color' => 'rgb(0 0 0 / 0.87)'
          ],
          [
            'slug' => 'text-medium',
            'name' => __('Text (Medium)', 'the-m-x'),
            'color' => 'rgb(0 0 0 / 0.7)'
          ],
          [
            'slug' => 'text-faded',
            'name' => __('Text (Faded)', 'the-m-x'),
            'color' => 'rgb(0 0 0 / 0.54)'
          ],
          [
            'slug' => 'text-light',
            'name' => __('Text (Light)', 'the-m-x'),
            'color' => 'rgb(0 0 0 / 0.4)'
          ],
          'text_contrast' => [
            'slug' => 'text-contrast',
            'name' => __('Text (Contrast)', 'the-m-x'),
            'color' => 'rgb(255 255 255 / 0.87)'
          ],
          'text_contrast_medium' => [
            'slug' => 'text-contrast-medium',
            'name' => __('Text Medium (Contrast)', 'the-m-x'),
            'color' => 'rgb(255 255 255 / 0.7)'
          ],
          'text_contrast_faded' => [
            'slug' => 'text-contrast-faded',
            'name' => __('Text Faded (Contrast)', 'the-m-x'),
            'color' => 'rgb(255 255 255 / 0.54)'
          ],
          'text_contrast_light' => [
            'slug' => 'text-contrast-light',
            'name' => __('Text Light (Contrast)', 'the-m-x'),
            'color' => 'rgb(255 255 255 / 0.4)'
          ],
        ],
        'gradients' => [
          [
            'slug' => 'primary',
            'name' => __('Primary Gradient', 'the-m-x'),
            'gradient' => 'linear-gradient(180deg, var(--wp--preset--color--primary-500) 0%, var(--wp--preset--color--primary-700) 100%)',
          ],
          [
            'slug' => 'primary-translucent',
            'name' => __('Primary Translucent Gradient', 'the-m-x'),
            'gradient' => 'linear-gradient(180deg, ' . $selected_scheme['gradients']['translucent-primary-start'] . ' 0%, ' . $selected_scheme['gradients']['translucent-primary-end'] . ' 100%)',
          ],
          [
            'slug' => 'accent',
            'name' => __('Accent Gradient', 'the-m-x'),
            'gradient' => 'linear-gradient(180deg, var(--wp--preset--color--accent-500) 0%, var(--wp--preset--color--accent-700) 100%)',
          ],
          [
            'slug' => 'accent-translucent',
            'name' => __('Accent Translucent Gradient', 'the-m-x'),
            'gradient' => 'linear-gradient(180deg, ' . $selected_scheme['gradients']['translucent-accent-start'] . ' 0%, ' . $selected_scheme['gradients']['translucent-accent-end'] . ' 100%)',
          ]
        ]
      ],
    ],
    ];

    // Overwrite theme.json configurations seamlessly
    return $theme_json->update_with($dynamic_data);
}
add_filter('wp_theme_json_data_theme', 'the_mx_theme_json_palette_switcher');
