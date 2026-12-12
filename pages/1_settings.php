
<?php

if (!defined('ABSPATH')) {
    exit;
}

$settings = get_option(
    $this->prefix . '_settings',
    []
);

$settings = wp_parse_args(
    $settings,
    [
        'mode' => 'both',
        'duration' => 600,
    ]
);
?>

<div class="wrap">
    <h1>Neo332 Viewport Motion</h1>

    <p style="
    max-width: 900px;
    padding: 12px 16px;
    background: #fff;
    border: 1px solid #dcdcde;
    border-left: 4px solid #d63638;
    ">

        <strong>Enjoying the plugin?</strong>
        Consider supporting its development. 

        <a href="https://kselax.github.io/support/"
            target="_blank"
            rel="noopener noreferrer"
        >
        ♥ Support the developer
        </a>

    </p>

    <form method="post">
        <?php wp_nonce_field($this->prefix . '_save'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">Animation Mode</th>
                <td>
                    <select name="mode" id="sr-lite-mode">
                        <option value="auto" <?php selected($settings['mode'], 'auto'); ?>>
                            Automatic
                        </option>
                        <option value="manual" <?php selected($settings['mode'], 'manual'); ?>>
                            Manual
                        </option>
                        <option value="both" <?php selected($settings['mode'], 'both'); ?>>
                            Automatic and Manual
                        </option>
                    </select>

                    <p class="description">
                        Automatic animates supported content blocks.
                        Manual animates blocks with the sr-reveal CSS class.
                    </p>
                </td>
            </tr>

            <tr>
                <th scope="row">Animation Duration</th>
                <td>
                    <input
                        type="number"
                        name="duration"
                        value="<?php echo esc_attr($settings['duration']); ?>"
                        min="200"
                        max="1500"
                        step="50"
                        class="small-text"
                    >
                    ms

                    <p class="description">
                        Animation duration in milliseconds. Use 600 for the default speed.
                    </p>
                </td>
            </tr>

            <tr id="sr-lite-manual-help">
                <th scope="row">Manual Animation</th>
                <td>
                    <p>
                        To animate a specific block, add the
                        <code>sr-reveal</code> CSS class in the block's
                        Advanced settings.
                    </p>

                    <p class="description">
                        In the WordPress editor, select a block and open
                        Advanced → Additional CSS class(es).
                    </p>
                </td>
            </tr>
        </table>

        <?php
        submit_button(
            'Save',
            'primary',
            $this->prefix . '_save'
        );
        ?>
    </form>
</div>