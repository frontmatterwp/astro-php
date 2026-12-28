<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3003 {
public static function f3003($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 23);
if ($t1) { break 1; }
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l5 = unpack('V', $__astroCompiler_M, $t2)[1];
$l6 = ($l5 + 8) & 0xFFFFFFFF;
C5931::f5931(($l4 + 16) & 0xFFFFFFFF, $l6);
$t3 = $l4 + 20; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l7 = ((unpack('V', $__astroCompiler_M, $t3)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t4 = $l4 + 16; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l8 = unpack('V', $__astroCompiler_M, $t4)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t5 = ($l7 === 0);
if ($t5) { break 5; }
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
$t6 = $l8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l9 = ord($__astroCompiler_M[$t6]);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t7 = ($l9 === 0);
if ($t7) { continue 1; }
break;
}
$t8 = $l5 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l10 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l11 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 24; $t11 = 0; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$__astroCompiler_M[$t10] = chr($t11 & 255); $__astroCompiler_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroCompiler_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroCompiler_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 352; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$t13 = $l5 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C1147::f1147(($l4 + 28) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t12)[1], unpack('V', $__astroCompiler_M, $t13)[1]);
$t14 = $l5 + 12; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l8 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l5 + 12; $t16 = 0; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l7 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l4 + 60; $t19 = 0; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 56; $t21 = $l8; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 52; $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$__astroCompiler_M[$t22] = chr($t23 & 255); $__astroCompiler_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroCompiler_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroCompiler_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l9 = ($l7 + (($l8 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t24 = $l4 + 48; $t25 = $l9; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$l5 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
$t26 = ($l7 === $l9);
if ($t26) { break 1; }
$t27 = (($l7 + 4) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l8 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l7; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ord($__astroCompiler_M[$t28]);
if ($t29) { break 2; }
C2734::f2734(($l4 + 28) & 0xFFFFFFFF, 0, $l8);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
continue 3;
} while (false);
$t30 = $l4 + 44; $t31 = $l9; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
C3004::f3004(($l4 + 44) & 0xFFFFFFFF);
do {
$t32 = $l4 + 32; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = ((unpack('V', $__astroCompiler_M, $t32)[1]) === 0);
if ($t33) { break 1; }
C3002::f3002(($l4 + 24) & 0xFFFFFFFF, ($l4 + 28) & 0xFFFFFFFF, $l3);
$t34 = $l4 + 24; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$l5 = unpack('V', $__astroCompiler_M, $t34)[1];
} while (false);
$t35 = ($l5 === 0);
if ($t35) { break 4; }
$t36 = $l5 + 4; $t37 = $l10; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l5; $t39 = $l11; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 4; $t41 = $l5; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2; $t43 = 15; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255);
break 6;
} while (false);
C3002::f3002(($l4 + 24) & 0xFFFFFFFF, ($l4 + 28) & 0xFFFFFFFF, $l3);
$t44 = $l3 + 352; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C2616::f2616(($l4 + 8) & 0xFFFFFFFF, ($l8 + 8) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t44)[1]);
$t45 = $l4 + 24; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$l5 = unpack('V', $__astroCompiler_M, $t45)[1];
$t46 = ($l5 === 0);
if ($t46) { break 4; }
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$t47 = $l4 + 8; if ($t47 < 0 || $t47 + 1 > $__astroCompiler_N) __oob($t47);
$t48 = $l4 + 12; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C2734::f2734(($l5 + 20) & 0xFFFFFFFF, ord($__astroCompiler_M[$t47]), unpack('V', $__astroCompiler_M, $t48)[1]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1100952);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1100920);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11809::f11809(1100936);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
