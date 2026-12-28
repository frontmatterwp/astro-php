<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11583 {
public static function f11583() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l0 = 0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l0 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l0;
$l1 = 3;
do {
$t0 = 0 + 1280556; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l2 = ((ord($__astroCompiler_M[$t0])) + 4294967295) & 0xFFFFFFFF;
$t1 = (($l2 & 255) < 3);
if ($t1) { break 1; }
C11575::f11575(($l0 + 4) & 0xFFFFFFFF, 1234988, 14);
do {
do {
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = ($l3 !== 4294967295);
if ($t3) { break 1; }
$l2 = 2;
break 2;
} while (false);
do {
do {
do {
do {
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 2; } else { break 3; }
} while (false);
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t7])) !== 48);
if ($t8) { break 2; }
$l1 = 3;
$l2 = 2;
$t9 = $l3;
if ($t9) { break 3; }
break 4;
} while (false);
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l4 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = ((unpack('V', $__astroCompiler_M, $t11)[1]) !== 1819047270);
if ($t12) { break 1; }
$l1 = 2;
$l2 = 1;
$t13 = $l3;
if ($t13) { break 2; }
break 3;
} while (false);
$l1 = 1;
$l2 = 0;
$t14 = ($l3 === 0);
if ($t14) { break 2; }
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l4 = unpack('V', $__astroCompiler_M, $t15)[1];
} while (false);
C70::f70($l4, $l3, 1);
} while (false);
$t16 = 0 + 1280556; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l3 = ord($__astroCompiler_M[$t16]);
$t17 = 0 + 1280556; $t18 = ($l3) ? $l3 : $l1; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$t19 = ($l3 === 0);
if ($t19) { break 1; }
$l2 = (($l3 < 4)) ? (($l3 + 4294967295) & 0xFFFFFFFF) : 4294967295;
} while (false);
$__astroCompiler_G0 = ($l0 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
