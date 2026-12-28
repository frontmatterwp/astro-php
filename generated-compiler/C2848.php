<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C2848 {
public static function f2848($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
$t0 = $l0 + 36; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l0 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 0);
if ($t2) { break 1; }
$t3 = $l0 + 40; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l3 = unpack('V', $__astroCompiler_M, $t3)[1];
$l4 = ($l2 + 224) & 0xFFFFFFFF;
$t4 = C1091::f1091($l1);
$l5 = $t4;
$t5 = C1092::f1092($l4, $l5);
$t6 = $t5 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l6 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = ($l6 === 0);
if ($t7) { break 1; }
$t8 = ($l6 !== $l3);
if ($t8) { break 1; }
$t9 = C2821::f2821(($l0 + 28) & 0xFFFFFFFF, $l2);
$l0 = $t9;
$t10 = $l0; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
$l7 = unpack('P', $__astroCompiler_M, $t10)[1];
$t11 = $l0 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 16; $t13 = unpack('V', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$__astroCompiler_M[$t12] = chr($t13 & 255); $__astroCompiler_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroCompiler_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroCompiler_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 8; $t15 = $l7; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = C2845::f2845($l4, $l5);
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $t16 + 8; $t19 = unpack('V', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C5757::f5757($l4, $l3, $l5);
$t20 = $l0 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
C5692::f5692($l4, unpack('V', $__astroCompiler_M, $t20)[1], $l5);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
