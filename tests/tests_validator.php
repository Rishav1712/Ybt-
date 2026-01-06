<?php
// tests/tests_validator.php
require_once __DIR__ . '/../app/services/Validator.php';

function assertTrue($cond, $msg='') { if (!$cond) { echo "FAIL: $msg\n"; exit(1);} }
function assertEqual($a,$b,$msg=''){ if ($a !== $b) { echo "FAIL: $msg - expected '".print_r($b,true)."' got '".print_r($a,true)."'\n"; exit(1);} }

// sanitizeString trims and removes control chars
$s = Validator::sanitizeString("  test\n\x00\x1F ", 10);
assertEqual($s, 'test', 'sanitizeString basic');

// sanitizeSlug
$slug = Validator::sanitizeSlug('My Product! 100%');
assertTrue(preg_match('/^[a-z0-9\-]+$/', $slug) === 1, 'slug chars');

// validateEmail
assertTrue(Validator::validateEmail('a@b.com') === true, 'valid email');
assertTrue(Validator::validateEmail('not-an-email') === false, 'invalid email');

// validatePrice
assertEqual(Validator::validatePrice('12.345'), 12.35, 'round price');
assertEqual(Validator::validatePrice('0'), 0.0, 'zero price');
assertTrue(Validator::validatePrice('abc') === null, 'invalid price returns null');

// sanitizeHtmlLimited
$in = '<p>Hello</p><script>alert(1)</script><b>bold</b>';
$out = Validator::sanitizeHtmlLimited($in);
assertTrue(strpos($out, '<script') === false, 'strip scripts');

echo "OK - Validator tests passed\n";
return 0;
