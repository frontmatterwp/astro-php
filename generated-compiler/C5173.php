<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5173 {
public static function f5173($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l1 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1 + 402; if ($t2 < 0 || $t2 + 2 > $__astroCompiler_N) __oob($t2);
$l5 = (ord($__astroCompiler_M[$t2]) | (ord($__astroCompiler_M[$t2 + 1]) << 8));
$l6 = (($l4 ^ 4294967295) + $l5) & 0xFFFFFFFF;
$t3 = $l2 + 402; $t4 = $l6; if ($t3 < 0 || $t3 + 2 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$l7 = ($l1 + 268) & 0xFFFFFFFF;
$l8 = ($l7 + (__mul32($l4, 12))) & 0xFFFFFFFF;
$t5 = $l8 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l3 + 16; $t7 = unpack('V', $__astroCompiler_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l8; if ($t8 < 0 || $t8 + 8 > $__astroCompiler_N) __oob($t8);
$t9 = $l3 + 8; $t10 = unpack('P', $__astroCompiler_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
__st64($__astroCompiler_M, $t9, $t10);
$l8 = ($l1 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t11 = $l8 + 16; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$t12 = $l3 + 40; $t13 = unpack('P', $__astroCompiler_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
__st64($__astroCompiler_M, $t12, $t13);
$t14 = $l8 + 8; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
$t15 = $l3 + 32; $t16 = unpack('P', $__astroCompiler_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
__st64($__astroCompiler_M, $t15, $t16);
$t17 = $l8; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$t18 = $l3 + 24; $t19 = unpack('P', $__astroCompiler_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
__st64($__astroCompiler_M, $t18, $t19);
do {
$t20 = ($l6 < 12);
if ($t20) { break 1; }
C11770::f11770(0, $l6, 11, 1143712);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = ($l5 - $l8) & 0xFFFFFFFF;
C5193::f5193(($l7 + (__mul32($l8, 12))) & 0xFFFFFFFF, $l5, ($l2 + 268) & 0xFFFFFFFF, $l6);
C5194::f5194(($l1 + (__mul32($l8, 24))) & 0xFFFFFFFF, $l5, $l2, $l6);
$t21 = $l1 + 402; $t22 = $l4; if ($t21 < 0 || $t21 + 2 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255);
$t23 = $l3 + 8; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l3 + 16; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0 + 8; $t28 = unpack('V', $__astroCompiler_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 24; if ($t29 < 0 || $t29 + 8 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 16; $t31 = unpack('P', $__astroCompiler_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$t32 = $l3 + 32; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 24; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 40; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l0 + 32; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
