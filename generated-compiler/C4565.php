<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4565 {
public static function f4565($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l5;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l6 = unpack('V', $__astroCompiler_M, $t0)[1];
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l7 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = (($l7 & 255) === 10);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = (($l7 & 255) === 87);
if ($t4) { break 2; }
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 2; }
$t6 = (($l7 & 255) !== 87);
if ($t6) { break 2; }
break 3;
} while (false);
C3985::f3985($l5, $l1);
$t7 = $l5 + 8; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) === 109);
if ($t8) { break 2; }
$t9 = $l2;
if ($t9) { break 2; }
} while (false);
$t10 = C4567::f4567($l1);
$t11 = $t10;
if ($t11) { break 3; }
} while (false);
$t12 = $l0 + 8; $t13 = 255; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255);
break 3;
} while (false);
do {
$t14 = $l3;
if ($t14) { break 1; }
$t15 = $l0 + 8; $t16 = 255; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255);
break 3;
} while (false);
$t17 = C3655::f3655($l1);
$t18 = $t17;
if ($t18) { break 1; }
$t19 = $l0 + 8; $t20 = 255; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255);
break 2;
} while (false);
$t21 = $l1 + 548; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C4568::f4568($l0, $l1, $l7, $l6, unpack('V', $__astroCompiler_M, $t21)[1]);
} while (false);
$__astroCompiler_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
