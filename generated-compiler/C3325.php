<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3325 {
public static function f3325($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$t1 = C2940::f2940($l4);
$l1 = $t1;
C2938::f2938(($l3 + 12) & 0xFFFFFFFF, $l0, $l5, $l1, $l2);
do {
do {
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l6 = ord($__astroCompiler_M[$t2]);
$t3 = ($l6 === 2);
if ($t3) { break 1; }
$t4 = $l3 + 44; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l7 = unpack('V', $__astroCompiler_M, $t4)[1];
$l0 = ($l2 + 224) & 0xFFFFFFFF;
$t5 = C3035::f3035($l0, $l1);
$l8 = $t5;
$t6 = ($l8 === 0);
if ($t6) { break 2; }
$t7 = C3436::f3436($l0, $l8, $l1, 0);
$l8 = $t7;
$t8 = $l2 + 352; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l9 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l3 + 48; $t10 = 0; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$t11 = $l3 + 12; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l3 + 56; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l3 + 20; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 64; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l3 + 76; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 72; $t20 = 4294967295; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = C2934::f2934(($l3 + 48) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF, $l8, $l6 & 1, 0, 0, $l2);
C1155::f1155(($l3 + 48) & 0xFFFFFFFF, $l9, 15, $t21);
$t22 = $l3 + 56; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$t23 = $l5 + 8; $t24 = unpack('P', $__astroCompiler_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
__st64($__astroCompiler_M, $t23, $t24);
$t25 = $l3 + 48; if ($t25 < 0 || $t25 + 8 > $__astroCompiler_N) __oob($t25);
$t26 = $l5; $t27 = unpack('P', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l2 + 312; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l2 = unpack('V', $__astroCompiler_M, $t28)[1];
$t29 = $l4 + 28; $t30 = $l8; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
C2889::f2889($l0, $l7, $l2);
$t31 = $l3 + 40; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$t32 = $l3 + 56; $t33 = unpack('V', $__astroCompiler_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 32; if ($t34 < 0 || $t34 + 8 > $__astroCompiler_N) __oob($t34);
$t35 = $l3 + 48; $t36 = unpack('P', $__astroCompiler_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
__st64($__astroCompiler_M, $t35, $t36);
C5777::f5777($l0, $l1, $l2, ($l3 + 48) & 0xFFFFFFFF);
C5782::f5782($l0, $l1, $l8);
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1111496);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
