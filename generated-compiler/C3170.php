<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3170 {
public static function f3170($l0, $l1, $l2) {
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
$l3 = ($__astroCompiler_G0 - 64) & 0xFFFFFFFF;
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
$t1 = ((ord($__astroCompiler_M[$t0])) !== 12);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) + 4294967248) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 3; } else { break 9; }
} while (false);
C11753::f11753(1094512, 40, 1107736);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l4 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = (unpack('V', $__astroCompiler_M, $t5)[1]) + 8; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 9);
if ($t7) { break 7; }
$t8 = $l2 + 352; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
C2616::f2616(($l3 + 16) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t8)[1]);
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) !== 12);
if ($t10) { break 2; }
$t11 = $l3 + 20; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l4 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l4 + 8; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = ((ord($__astroCompiler_M[$t12])) !== 48);
if ($t13) { break 3; }
$t14 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l5 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l4 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l4 + 16; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l7 = ord($__astroCompiler_M[$t16]);
$t17 = $l4 + 20; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$l8 = unpack('V', $__astroCompiler_M, $t17)[1];
$t18 = $l4 + 28; if ($t18 < 0 || $t18 + 1 > $__astroCompiler_N) __oob($t18);
$l9 = ord($__astroCompiler_M[$t18]);
$t19 = $l4 + 12; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$t20 = $l4 + 16; if ($t20 < 0 || $t20 + 1 > $__astroCompiler_N) __oob($t20);
$t21 = $l4 + 20; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
C6183::f6183(($l3 + 8) & 0xFFFFFFFF, ord($__astroCompiler_M[$t20]), unpack('V', $__astroCompiler_M, $t21)[1]);
$t22 = $l3 + 8; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = $l3 + 12; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
C3165::f3165($l3, $l0, $l5, $l6, $l9, ord($__astroCompiler_M[$t22]), unpack('V', $__astroCompiler_M, $t23)[1], $l7, $l8, $l2);
$t24 = $l3 + 4; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l4 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l3; if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$l2 = ord($__astroCompiler_M[$t25]);
break 6;
} while (false);
$t26 = $l4 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = (unpack('V', $__astroCompiler_M, $t26)[1]) + 8; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = ((ord($__astroCompiler_M[$t27])) !== 9);
if ($t28) { break 6; }
$t29 = $l2 + 352; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l5 = unpack('V', $__astroCompiler_M, $t29)[1];
C2616::f2616(($l3 + 40) & 0xFFFFFFFF, $l1, $l5);
$t30 = $l3 + 40; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = ((ord($__astroCompiler_M[$t30])) !== 12);
if ($t31) { break 3; }
$t32 = $l3 + 44; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l4 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l4 + 8; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$t34 = ((ord($__astroCompiler_M[$t33])) !== 49);
if ($t34) { break 4; }
$t35 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l6 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l4 + 4; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l7 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 16; if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$l8 = ord($__astroCompiler_M[$t37]);
$t38 = $l4 + 20; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l9 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l4 + 28; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$l10 = ord($__astroCompiler_M[$t39]);
$t40 = $l4 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l4 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l4 + 20; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$l11 = unpack('V', $__astroCompiler_M, $t41)[1];
$t42 = $l4 + 16; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$l12 = unpack('V', $__astroCompiler_M, $t42)[1];
$t43 = $l4 + 32; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$t44 = $l3 + 56; $t45 = unpack('V', $__astroCompiler_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l4 + 24; if ($t46 < 0 || $t46 + 8 > $__astroCompiler_N) __oob($t46);
$t47 = $l3 + 48; $t48 = unpack('P', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroCompiler_N) __oob($t47);
__st64($__astroCompiler_M, $t47, $t48);
C1106::f1106(($l3 + 32) & 0xFFFFFFFF, $l5, $l12, $l11, ($l3 + 48) & 0xFFFFFFFF);
$t49 = $l3 + 36; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
C3165::f3165(($l3 + 24) & 0xFFFFFFFF, $l0, $l6, $l7, $l10, 5, unpack('V', $__astroCompiler_M, $t49)[1], $l8, $l9, $l2);
$t50 = $l3 + 28; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l4 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l3 + 24; if ($t51 < 0 || $t51 + 1 > $__astroCompiler_N) __oob($t51);
$l2 = ord($__astroCompiler_M[$t51]);
break 5;
} while (false);
C11753::f11753(1094512, 40, 1107800);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1107784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1107768);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11753::f11753(1094512, 40, 1107752);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = $l1; $t53 = $l2; if ($t52 < 0 || $t52 + 1 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 4; $t55 = $l4; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
