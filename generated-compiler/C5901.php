<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5901 {
public static function f5901($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
do {
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ((unpack('V', $__astroCompiler_M, $t1)[1]) === 0);
if ($t2) { break 1; }
$l4 = ($l0 + 16) & 0xFFFFFFFF;
$t3 = $l1 + 116; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l5 = ord($__astroCompiler_M[$t3]);
$l6 = ($l5) ? 7171 : 7170;
$t4 = $l0 + 67; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l7 = (ord($__astroCompiler_M[$t4])) ? 65568 : 32;
do {
$t5 = $l5;
if ($t5) { break 1; }
$t6 = $l3 & 1;
if ($t6) { break 1; }
$t7 = C5866::f5866($l1);
$l6 = ($t7) ? 0 : 7170;
} while (false);
$t8 = $l0 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l5 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l0 + 8; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l8 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l2 + 24; $t12 = unpack('V', $__astroCompiler_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = $l2 + 16; $t15 = unpack('P', $__astroCompiler_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = C5665::f5665($l1, $l8, $l5, ($l2 + 16) & 0xFFFFFFFF, $l7, $l6);
$l4 = $t16;
$t17 = $l0 + 32; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 68; if ($t19 < 0 || $t19 + 1 > $__astroCompiler_N) __oob($t19);
$t20 = ((ord($__astroCompiler_M[$t19])) !== 1);
if ($t20) { break 1; }
C2896::f2896(($l1 + 160) & 0xFFFFFFFF, $l4);
} while (false);
do {
$t21 = (($l3 & 1) === 0);
if ($t21) { break 1; }
$t22 = $l1 + 104; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C5719::f5719(($l2 + 8) & 0xFFFFFFFF, ($l1 + 204) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t22)[1]);
$t23 = $l2 + 8; if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = ((ord($__astroCompiler_M[$t23])) !== 9);
if ($t24) { break 1; }
$t25 = $l2 + 12; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l3 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l3 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = ((unpack('V', $__astroCompiler_M, $t26)[1]) === $l0);
if ($t27) { break 1; }
$t28 = $l1 + 108; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = C5779::f5779(($l1 + 120) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t28)[1]);
$l0 = $t29;
$l1 = 128;
do {
do {
$t30 = $l3 + 28; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ord($__astroCompiler_M[$t30]);
if ($t31 === 0) { break 3; } elseif ($t31 === 1) { break 2; } elseif ($t31 === 2) { break 1; } else { break 3; }
} while (false);
$l1 = 256;
} while (false);
$t32 = $l0; if ($t32 < 0 || $t32 + 2 > $__astroCompiler_N) __oob($t32);
$t33 = $l0; $t34 = ((ord($__astroCompiler_M[$t32]) | (ord($__astroCompiler_M[$t32 + 1]) << 8))) | $l1; if ($t33 < 0 || $t33 + 2 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
