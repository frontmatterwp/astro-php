<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3169 {
public static function f3169($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 80) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) !== 29);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) + 4294967248) & 0xFFFFFFFF;
if ($t4 === 0) { break 3; } elseif ($t4 === 1) { break 2; } else { break 9; }
} while (false);
C11753::f11753(1094512, 40, 1107640);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l4 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]) + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) === 9);
if ($t7) { break 2; }
break 7;
} while (false);
$t8 = $l4 + 12; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = (unpack('V', $__astroCompiler_M, $t8)[1]) + 8; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 9);
if ($t10) { break 6; }
$t11 = $l2 + 352; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
C2616::f2616(($l3 + 16) & 0xFFFFFFFF, $l1, $l5);
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 29);
if ($t13) { break 2; }
$t14 = $l3 + 20; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l4 + 8; if ($t15 < 0 || $t15 + 1 > $__astroCompiler_N) __oob($t15);
$t16 = ((ord($__astroCompiler_M[$t15])) !== 48);
if ($t16) { break 3; }
$t17 = $l4 + 12; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C1550::f1550(($l3 + 64) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t17)[1]);
$t18 = $l4 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = C6182::f6182(((unpack('V', $__astroCompiler_M, $t18)[1]) + 16) & 0xFFFFFFFF);
C2616::f2616(($l3 + 8) & 0xFFFFFFFF, $t19, $l5);
$t20 = $l3 + 68; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = $l3 + 72; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$t22 = $l3 + 8; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C3163::f3163($l3, $l0, unpack('V', $__astroCompiler_M, $t20)[1], unpack('V', $__astroCompiler_M, $t21)[1], $l4, ord($__astroCompiler_M[$t22]), unpack('V', $__astroCompiler_M, $t23)[1], $l2);
$t24 = $l3; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l2 = ord($__astroCompiler_M[$t24]);
$t25 = $l3 + 4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$t26 = $l1 + 4; $t27 = unpack('V', $__astroCompiler_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1; $t29 = $l2; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255);
C20::f20(($l3 + 64) & 0xFFFFFFFF);
break 6;
} while (false);
$t30 = $l2 + 352; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l6 = unpack('V', $__astroCompiler_M, $t30)[1];
C2616::f2616(($l3 + 40) & 0xFFFFFFFF, $l1, $l6);
$t31 = $l3 + 40; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = ((ord($__astroCompiler_M[$t31])) !== 29);
if ($t32) { break 3; }
$t33 = $l3 + 44; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l4 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 8; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) !== 49);
if ($t35) { break 4; }
$t36 = $l4 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
C1548::f1548(($l3 + 52) & 0xFFFFFFFF, unpack('V', $__astroCompiler_M, $t36)[1]);
$t37 = $l4 + 12; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l5 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l5 + 20; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l7 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l5 + 16; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$l8 = unpack('V', $__astroCompiler_M, $t39)[1];
$t40 = $l5 + 32; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l3 + 72; $t42 = unpack('V', $__astroCompiler_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 24; if ($t43 < 0 || $t43 + 8 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 64; $t45 = unpack('P', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
__st64($__astroCompiler_M, $t44, $t45);
C1106::f1106(($l3 + 32) & 0xFFFFFFFF, $l6, $l8, $l7, ($l3 + 64) & 0xFFFFFFFF);
$t46 = $l3 + 56; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l3 + 60; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$t48 = $l3 + 36; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
C3163::f3163(($l3 + 24) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t46)[1], unpack('V', $__astroCompiler_M, $t47)[1], $l4, 5, unpack('V', $__astroCompiler_M, $t48)[1], $l2);
$t49 = $l3 + 24; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$l2 = ord($__astroCompiler_M[$t49]);
$t50 = $l3 + 28; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = $l1 + 4; $t52 = unpack('V', $__astroCompiler_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1; $t54 = $l2; if ($t53 < 0 || $t53 + 1 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255);
C20::f20(($l3 + 52) & 0xFFFFFFFF);
break 5;
} while (false);
C11753::f11753(1094512, 40, 1107720);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1107704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1107688);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1107672);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
