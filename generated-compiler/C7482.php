<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7482 {
public static function f7482($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l11 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l11;
$t0 = $l11 + 32; $t1 = $l10; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l11 + 28; $t3 = $l9; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$__astroCompiler_M[$t2] = chr($t3 & 255); $__astroCompiler_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroCompiler_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroCompiler_M[$t2 + 3] = chr(($t3 >> 24) & 255);
C7478::f7478(($l11 + 16) & 0xFFFFFFFF, $l0);
$t4 = $l11 + 20; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l12 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l11 + 16; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l9 = unpack('V', $__astroCompiler_M, $t5)[1];
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l10 = $l9;
$t6 = ($l10 === $l12);
if ($t6) { break 3; }
$l9 = ($l10 + 12) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
$t7 = $l10; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l0 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = ((__s32($l0) < __s32(2147483652))) ? (($l0 + 2147483649) & 0xFFFFFFFF) : 0;
if ($t8 === 0) { break 1; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 3; } elseif ($t8 === 3) { break 4; } elseif ($t8 === 4) { break 5; } else { break 1; }
} while (false);
$t9 = (($l10 + 4) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$t10 = (($l10 + 8) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = C7483::f7483(($l11 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t9)[1], unpack('V', $__astroCompiler_M, $t10)[1]);
$t12 = ($t11 === 0);
if ($t12) { continue 7; }
break 9;
} while (false);
C11574::f11574(($l11 + 8) & 0xFFFFFFFF, $l3, $l4);
$t13 = $l11 + 8; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = ($l0 === 0);
if ($t14) { break 5; }
$t15 = $l11 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
C3069::f3069($l11, $l0, unpack('V', $__astroCompiler_M, $t15)[1]);
$t16 = $l11; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l0 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l0 === 0);
if ($t17) { break 7; }
$t18 = $l11 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l13 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = C7400::f7400($l0, $l13);
$t20 = $t19;
if ($t20) { break 4; }
$t21 = C7483::f7483(($l11 + 28) & 0xFFFFFFFF, $l0, $l13);
$t22 = ($t21 === 0);
if ($t22) { continue 6; }
break 8;
} while (false);
$t23 = C7483::f7483(($l11 + 28) & 0xFFFFFFFF, $l5, $l6);
$t24 = ($t23 === 0);
if ($t24) { continue 5; }
break 7;
} while (false);
$t25 = C7483::f7483(($l11 + 28) & 0xFFFFFFFF, $l1, $l2);
$t26 = ($t25 === 0);
if ($t26) { continue 4; }
break 6;
} while (false);
$t27 = C7483::f7483(($l11 + 28) & 0xFFFFFFFF, $l7, $l8);
$t28 = ($t27 === 0);
if ($t28) { continue 3; }
break 5;
} while (false);
C7479::f7479(($l11 + 36) & 0xFFFFFFFF, $l0, $l13);
$t29 = $l11 + 40; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$t30 = $l11 + 44; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = C7483::f7483(($l11 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t29)[1], unpack('V', $__astroCompiler_M, $t30)[1]);
$l0 = $t31;
C7461::f7461(($l11 + 36) & 0xFFFFFFFF);
$t32 = ($l0 === 0);
if ($t32) { continue 2; }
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
$__astroCompiler_G0 = ($l11 + 48) & 0xFFFFFFFF;
return (int)(($l10 !== $l12));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
