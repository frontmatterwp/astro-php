<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1427 {
public static function f1427($l0, $l1, $l2) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l6 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = unpack('V', $__astroCompiler_M, $t3)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = ($l6 === $l7);
if ($t4) { break 2; }
$l8 = ($l6 + 32) & 0xFFFFFFFF;
$t5 = $l1; $t6 = $l8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
$l9 = ($l6 + 16) & 0xFFFFFFFF;
$t7 = $l9; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l10 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ($l10 === 0);
if ($t8) { break 1; }
do {
$l11 = ($l6 + 20) & 0xFFFFFFFF;
$t9 = $l11; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l12 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = (($l6 + 8) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (($l6 + 12) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$t12 = C716::f716($l10, $l12, unpack('V', $__astroCompiler_M, $t10)[1], unpack('V', $__astroCompiler_M, $t11)[1]);
$t13 = $t12;
if ($t13) { break 1; }
$t14 = $l5; $t15 = 1; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255);
$t16 = $l11; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l12 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l10 = unpack('V', $__astroCompiler_M, $t17)[1];
} while (false);
$t18 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C1105::f1105(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t18)[1], 0, 0, $l10, $l12);
$l6 = 5;
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l10 = unpack('V', $__astroCompiler_M, $t19)[1];
break 2;
} while (false);
$t20 = $l5; $t21 = 1; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255);
$t22 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
C1159::f1159($l3, unpack('V', $__astroCompiler_M, $t22)[1]);
$l6 = 28;
$t23 = $l3 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l10 = unpack('V', $__astroCompiler_M, $t23)[1];
} while (false);
C1409::f1409(($l3 + 16) & 0xFFFFFFFF, $l6, $l10);
$t24 = $l3 + 16; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) === 255);
if ($t25) { break 2; }
do {
$t26 = $l0 + 4; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l6 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = $l0 + 8; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$t28 = ($l6 !== (unpack('V', $__astroCompiler_M, $t27)[1]));
if ($t28) { break 1; }
C1428::f1428($l0, $l1);
} while (false);
$t29 = $l0 + 4; $t30 = ($l6 + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$l6 = ((unpack('V', $__astroCompiler_M, $t31)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t32 = $l3 + 16; if ($t32 < 0 || $t32 + 8 > $__astroCompiler_N) __oob($t32);
$t33 = $l6; $t34 = unpack('P', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroCompiler_N) __oob($t33);
__st64($__astroCompiler_M, $t33, $t34);
$t35 = $l3 + 24; if ($t35 < 0 || $t35 + 8 > $__astroCompiler_N) __oob($t35);
$t36 = $l6 + 8; $t37 = unpack('P', $__astroCompiler_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroCompiler_N) __oob($t36);
__st64($__astroCompiler_M, $t36, $t37);
$l6 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
