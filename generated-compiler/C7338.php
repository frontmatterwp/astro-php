<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7338 {
public static function f7338($l0, $l1) {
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
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__astroCompiler_G0 - 1024) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 0;
$t0 = $l2 + 1016; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255);
$t2 = $l1 + 976; if ($t2 < 0 || $t2 + 1 > $__astroCompiler_N) __oob($t2);
$l4 = ord($__astroCompiler_M[$t2]);
C7317::f7317(($l2 + 32) & 0xFFFFFFFF, ($l2 + 40) & 0xFFFFFFFF, $l4, 1198020);
$t3 = $l2 + 32; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l5 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l2 + 36; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l6 = unpack('V', $__astroCompiler_M, $t4)[1];
C7317::f7317(($l2 + 24) & 0xFFFFFFFF, $l1, $l4, 1198036);
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l7 = unpack('V', $__astroCompiler_M, $t5)[1];
$l6 = (($l6 < $l7)) ? $l6 : $l7;
$l8 = ($l2 + 152) & 0xFFFFFFFF;
$t6 = $l2 + 24; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l9 = unpack('V', $__astroCompiler_M, $t6)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t7 = ($l6 === 0);
if ($t7) { break 2; }
$t8 = (($l9 + $l3) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l7 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l10 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l7; $t11 = ($l10 + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = (__s32($l10) <= __s32(4294967295));
if ($t12) { break 3; }
$t13 = (($l5 + $l3) & 0xFFFFFFFF); $t14 = $l7; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C7317::f7317(($l2 + 16) & 0xFFFFFFFF, $l8, $l4, 1198052);
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l9 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l2 + 20; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l3 = unpack('V', $__astroCompiler_M, $t16)[1];
C7317::f7317(($l2 + 8) & 0xFFFFFFFF, ($l1 + 112) & 0xFFFFFFFF, $l4, 1198068);
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l6 = unpack('V', $__astroCompiler_M, $t17)[1];
$l10 = (($l3 < $l6)) ? $l3 : $l6;
$l3 = 0;
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t19 = ($l10 === 0);
if ($t19) { break 2; }
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$t20 = $l6; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$l11 = unpack('P', $__astroCompiler_M, $t20)[1];
$t21 = $l6 + 8; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
$l12 = unpack('P', $__astroCompiler_M, $t21)[1];
$t22 = $l6 + 16; if ($t22 < 0 || $t22 + 8 > $__astroCompiler_N) __oob($t22);
$l13 = unpack('P', $__astroCompiler_M, $t22)[1];
$l7 = ($l9 + $l3) & 0xFFFFFFFF;
$t23 = $l6 + 24; if ($t23 < 0 || $t23 + 8 > $__astroCompiler_N) __oob($t23);
$t24 = $l7 + 24; $t25 = unpack('P', $__astroCompiler_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroCompiler_N) __oob($t24);
__st64($__astroCompiler_M, $t24, $t25);
$t26 = $l7 + 16; $t27 = $l13; if ($t26 < 0 || $t26 + 8 > $__astroCompiler_N) __oob($t26);
__st64($__astroCompiler_M, $t26, $t27);
$t28 = $l7 + 8; $t29 = $l12; if ($t28 < 0 || $t28 + 8 > $__astroCompiler_N) __oob($t28);
__st64($__astroCompiler_M, $t28, $t29);
$t30 = $l7; $t31 = $l11; if ($t30 < 0 || $t30 + 8 > $__astroCompiler_N) __oob($t30);
__st64($__astroCompiler_M, $t30, $t31);
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l2 + 1016; $t33 = $l4; if ($t32 < 0 || $t32 + 1 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255);
__copy($__astroCompiler_M, $l0, ($l2 + 40) & 0xFFFFFFFF, 984);
$__astroCompiler_G0 = ($l2 + 1024) & 0xFFFFFFFF;
return;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
