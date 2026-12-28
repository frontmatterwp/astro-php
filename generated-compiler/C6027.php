<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6027 {
public static function f6027($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C6028::f6028($l0, $l1, 0);
break 2;
} while (false);
do {
do {
do {
$t2 = $l1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 3; }
} while (false);
$t3 = $l0 + 4; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
break 3;
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = unpack('V', $__astroCompiler_M, $t5)[1];
if ($t6) { break 2; }
$t7 = $l0 + 4; $t8 = 1; if ($t7 < 0 || $t7 + 8 > $__astroCompiler_N) __oob($t7);
__st64($__astroCompiler_M, $t7, $t8);
break 2;
} while (false);
C5972::f5972(($l2 + 4) & 0xFFFFFFFF, $l1);
do {
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = ((unpack('V', $__astroCompiler_M, $t9)[1]) === 0);
if ($t10) { break 1; }
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C5973::f5973(($l2 + 4) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t11)[1]);
} while (false);
C6028::f6028(($l2 + 4) & 0xFFFFFFFF, $l1, 0);
C5974::f5974($l0);
$t12 = $l2 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('V', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 4; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
