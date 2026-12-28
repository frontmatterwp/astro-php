<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11470 {
public static function f11470($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C11440::f11440(($l1 + 48) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 48; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
C11426::f11426(($l1 + 48) & 0xFFFFFFFF);
$l2 = 0;
break 2;
} while (false);
$t2 = $l1 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l2 = unpack('V', $__astroCompiler_M, $t2)[1];
C11426::f11426(($l1 + 48) & 0xFFFFFFFF);
C244::f244(($l1 + 8) & 0xFFFFFFFF, $l2);
$l2 = 0;
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C7210::f7210(unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1], 1228641, 2);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
C7511::f7511($l1, $l0);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l3 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
C11460::f11460(($l1 + 48) & 0xFFFFFFFF, $l0);
$t9 = $l1 + 52; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l0 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
do {
$t10 = $l1 + 48; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l2 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = ($l2 === 4294967295);
if ($t11) { break 1; }
$t12 = $l1 + 72; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l1 + 40; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l1 + 64; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l1 + 32; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l1 + 56; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 24; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$t21 = $l1 + 20; $t22 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 16; $t24 = $l2; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$__astroCompiler_M[$t23] = chr($t24 & 255); $__astroCompiler_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroCompiler_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroCompiler_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l2 = 0;
break 2;
} while (false);
do {
$t25 = $l0; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = ((unpack('V', $__astroCompiler_M, $t25)[1]) !== 14);
if ($t26) { break 1; }
$t27 = $l1 + 16; $t28 = 4294967295; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l2 = 1;
break 2;
} while (false);
C11436::f11436(($l1 + 16) & 0xFFFFFFFF, $l0);
$t29 = $l1 + 44; $t30 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 40; $t32 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 16; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = (int)(((unpack('V', $__astroCompiler_M, $t33)[1]) === 4294967295));
} while (false);
C11426::f11426(($l1 + 16) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
