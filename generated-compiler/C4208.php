<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4208 {
public static function f4208($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroCompiler_G0 - 128) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 12; $t2 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
do {
$l5 = ($l1 + 236) & 0xFFFFFFFF;
$t3 = C6873::f6873($l5, ($l3 + 12) & 0xFFFFFFFF);
$t4 = $t3;
if ($t4) { break 1; }
C3640::f3640(($l3 + 16) & 0xFFFFFFFF, $l1);
C4198::f4198(($l3 + 108) & 0xFFFFFFFF, $l1);
do {
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) < 2);
if ($t6) { break 1; }
$t7 = $l1 + 312; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = unpack('V', $__astroCompiler_M, $t7)[1];
if ($t8) { break 1; }
$t9 = $l3 + 116; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l6 = unpack('V', $__astroCompiler_M, $t9)[1];
C4195::f4195($l3, $l1, ($l3 + 108) & 0xFFFFFFFF, $l2);
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l2;
if ($t11) { break 3; }
$t12 = ($l6 === 0);
if ($t12) { break 3; }
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$t14 = ((ord($__astroCompiler_M[$t13])) === 99);
if ($t14) { break 3; }
C4209::f4209($l5, $l4);
C3614::f3614($l1, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
C4209::f4209($l5, $l4);
C3614::f3614($l1, ($l3 + 16) & 0xFFFFFFFF);
} while (false);
$l1 = 255;
$l7 = 0;
break 2;
} while (false);
C3642::f3642(($l3 + 16) & 0xFFFFFFFF);
$l1 = 11;
} while (false);
$t15 = $l0 + 4; $t16 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l1; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$__astroCompiler_G0 = ($l3 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
