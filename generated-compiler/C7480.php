<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7480 {
public static function f7480($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l10 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l10;
C7478::f7478(($l10 + 24) & 0xFFFFFFFF, $l0);
$t0 = $l10 + 28; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l11 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l10 + 24; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l12 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l0 = $l12;
$t2 = ($l0 === $l11);
if ($t2) { break 3; }
$l12 = ($l0 + 12) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l13 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ((__s32($l13) < __s32(2147483652))) ? (($l13 + 2147483649) & 0xFFFFFFFF) : 0;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } elseif ($t4 === 3) { break 4; } elseif ($t4 === 4) { break 5; } else { break 1; }
} while (false);
$t5 = (($l0 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (($l0 + 8) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = C7481::f7481($l9, unpack('V', $__astroCompiler_M, $t5)[1], unpack('V', $__astroCompiler_M, $t6)[1]);
$t8 = ($t7 === 0);
if ($t8) { continue 7; }
break 9;
} while (false);
C11574::f11574(($l10 + 16) & 0xFFFFFFFF, $l3, $l4);
$t9 = $l10 + 16; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l13 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = ($l13 === 0);
if ($t10) { break 5; }
$t11 = $l10 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
C3069::f3069(($l10 + 8) & 0xFFFFFFFF, $l13, unpack('V', $__astroCompiler_M, $t11)[1]);
$t12 = $l10 + 8; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l13 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = ($l13 === 0);
if ($t13) { break 7; }
$t14 = $l10 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l14 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = C7400::f7400($l13, $l14);
$t16 = $t15;
if ($t16) { break 4; }
$t17 = C7481::f7481($l9, $l13, $l14);
$t18 = ($t17 === 0);
if ($t18) { continue 6; }
break 8;
} while (false);
$t19 = C7481::f7481($l9, $l5, $l6);
$t20 = ($t19 === 0);
if ($t20) { continue 5; }
break 7;
} while (false);
$t21 = C7481::f7481($l9, $l1, $l2);
$t22 = ($t21 === 0);
if ($t22) { continue 4; }
break 6;
} while (false);
$t23 = C7481::f7481($l9, $l7, $l8);
$t24 = ($t23 === 0);
if ($t24) { continue 3; }
break 5;
} while (false);
C7479::f7479(($l10 + 36) & 0xFFFFFFFF, $l13, $l14);
$t25 = $l10 + 40; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l10 + 44; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = C7481::f7481($l9, unpack('V', $__astroCompiler_M, $t25)[1], unpack('V', $__astroCompiler_M, $t26)[1]);
$l13 = $t27;
C7461::f7461(($l10 + 36) & 0xFFFFFFFF);
$t28 = ($l13 === 0);
if ($t28) { continue 2; }
break 4;
} while (false);
break;
}
C11809::f11809(1198496);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1198512);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l10 + 48) & 0xFFFFFFFF;
return (int)(($l0 !== $l11));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
