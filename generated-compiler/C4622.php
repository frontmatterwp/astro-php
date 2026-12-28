<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4622 {
public static function f4622($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 548; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 304; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = $l1 + 308; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C974::f974(($l3 + 24) & 0xFFFFFFFF, $l4, unpack('V', $__astroCompiler_M, $t1)[1], unpack('V', $__astroCompiler_M, $t2)[1]);
$l5 = 255;
$l6 = 0;
do {
$t3 = $l3 + 24; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l7 === 0);
if ($t4) { break 1; }
$t5 = $l3 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l8 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = C7186::f7186($l7, $l8, 1114588, 3);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
C3784::f3784(($l3 + 16) & 0xFFFFFFFF, $l7, $l8, 3, 1117640);
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 20; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
C3504::f3504(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t8)[1], unpack('V', $__astroCompiler_M, $t9)[1], 1114608, 3);
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = ((unpack('V', $__astroCompiler_M, $t10)[1]) !== 1);
if ($t11) { break 1; }
$t12 = $l3 + 12; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l5 = ((unpack('V', $__astroCompiler_M, $t12)[1]) + 3) & 0xFFFFFFFF;
C3087::f3087($l3, $l7, $l8, 3, $l5, 1117656);
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l5 = ((($l4 + $l5) & 0xFFFFFFFF) + 3) & 0xFFFFFFFF;
$t14 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = C3668::f3668(unpack('V', $__astroCompiler_M, $t13)[1], $l2, $l5, unpack('V', $__astroCompiler_M, $t14)[1], unpack('V', $__astroCompiler_M, $t15)[1]);
$l6 = $t16;
$t17 = $l1 + 48; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l1 + 56; $t19 = ((unpack('V', $__astroCompiler_M, $t17)[1]) + $l5) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C3970::f3970(($l3 + 32) & 0xFFFFFFFF, $l1);
$t20 = $l3 + 32; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l9 = unpack('P', $__astroCompiler_M, $t20)[1];
$t21 = $l3 + 40; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$t22 = $l1 + 296; $t23 = unpack('P', $__astroCompiler_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
__st64($__astroCompiler_M, $t22, $t23);
$t24 = $l1 + 288; $t25 = $l9; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$l5 = 7;
} while (false);
$t26 = $l0 + 4; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = $l5; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
