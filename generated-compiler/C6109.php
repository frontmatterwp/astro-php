<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6109 {
public static function f6109($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
$t0 = ((($l3 + 4294967294) & 0xFFFFFFFF) >= 35);
if ($t0) { break 1; }
C5971::f5971($l4, $l1, $l2, 43);
do {
$t1 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = $l4 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l6 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = C5969::f5969($l5, $l6, 43);
$l7 = $t4;
$l1 = ($l7) ? $l1 : $l5;
$l2 = ($l7) ? $l2 : $l6;
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 2; }
do {
$t6 = C5969::f5969($l1, $l2, 95);
$t7 = $t6;
if ($t7) { break 1; }
C6034::f6034(($l4 + 8) & 0xFFFFFFFF, $l2);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l6 = ord($__astroCompiler_M[$t9]);
$l5 = ($l6 + 4294967248) & 0xFFFFFFFF;
$t10 = (($l5 & 255) < 10);
if ($t10) { break 5; }
$t11 = (((($l6 + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t11) { break 4; }
$t12 = (((($l6 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t12) { break 2; }
$t13 = (($l6 & 255) !== 95);
if ($t13) { break 6; }
break 8;
} while (false);
do {
$t14 = ((__popcnt($l3)) === 1);
if ($t14) { break 1; }
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l4 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
C6046::f6046(($l4 + 20) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t15)[1], unpack('V', $__astroCompiler_M, $t16)[1], $l3);
break 13;
} while (false);
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l4 + 16; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
C6018::f6018(unpack('V', $__astroCompiler_M, $t17)[1], unpack('V', $__astroCompiler_M, $t18)[1]);
$l2 = __clz32($l3);
$t19 = ($l2 === 31);
if ($t19) { break 2; }
$t20 = $l4 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l1 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l5 = unpack('V', $__astroCompiler_M, $t21)[1];
do {
$l2 = $l2 ^ 31;
$t22 = __remu(32, $l2);
if ($t22) { break 1; }
C6045::f6045(($l4 + 20) & 0xFFFFFFFF, $l5, $l1, $l2);
break 13;
} while (false);
C6047::f6047(($l4 + 20) & 0xFFFFFFFF, $l5, $l1, $l2);
break 12;
} while (false);
$l5 = ($l6 + 4294967241) & 0xFFFFFFFF;
break 3;
} while (false);
C11820::f11820(1160404);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l6 + 4294967209) & 0xFFFFFFFF;
} while (false);
$t23 = (($l5 & 255) < ($l3 & 255));
if ($t23) { break 2; }
} while (false);
$t24 = $l0; $t25 = 4294967294; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 4; $t27 = 1; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
C6044::f6044(($l4 + 8) & 0xFFFFFFFF);
break 8;
} while (false);
C3077::f3077(($l4 + 8) & 0xFFFFFFFF, $l5);
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l0; $t29 = 4294967294; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = 1; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255);
break 4;
} while (false);
C11769::f11769(1155700, 63, 1160388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l0; $t33 = 4294967294; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0 + 4; $t35 = 0; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
break 2;
} while (false);
$t36 = $l4 + 28; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = $l0 + 8; $t38 = unpack('V', $__astroCompiler_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4 + 20; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
$t40 = $l0; $t41 = unpack('P', $__astroCompiler_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroCompiler_N) __oob($t40);
__st64($__astroCompiler_M, $t40, $t41);
C6044::f6044(($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
