<?php
require(__DIR__.'/../../config.php');
require_login();                         // force login

$PAGE->set_url(new moodle_url('/local/helloworld/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Hello World');
$PAGE->set_heading('Hello World Plugin Demo');

echo $OUTPUT->header();
echo html_writer::tag('h2', 'Hello, Moodle World! 🎉');
echo $OUTPUT->footer();
