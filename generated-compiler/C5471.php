<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5471 {
public static function f5471($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$t1 = ((ord($__astroCompiler_M[$t0])) + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } else { break 1; }
} while (false);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) + 1) & 0xFFFFFFFF;
do {
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = ((unpack('V', $__astroCompiler_M, $t4)[1]) === 0);
if ($t5) { break 1; }
C5931::f5931($l2, ($l4 + 8) & 0xFFFFFFFF);
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l5 = ((unpack('V', $__astroCompiler_M, $t6)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l1 = unpack('V', $__astroCompiler_M, $t7)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t8 = ($l5 === 0);
if ($t8) { break 2; }
$l6 = 2;
do {
$t9 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10) { break 1; }
$l6 = 1;
$t11 = $l0; $t12 = ($l3 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = (($l1 + 4) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
C5584::f5584($l0, ((unpack('V', $__astroCompiler_M, $t13)[1]) + 8) & 0xFFFFFFFF);
$t14 = $l0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l3 = unpack('V', $__astroCompiler_M, $t14)[1];
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l3 = ($l6 + $l3) & 0xFFFFFFFF;
$t15 = $l0; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 8; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = $l0 + 8; $t19 = ((unpack('V', $__astroCompiler_M, $t17)[1]) + 1) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = $l0; $t21 = ($l3 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 56; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l1 === 0);
if ($t23) { break 6; }
C5585::f5585($l0, $l1);
break 6;
} while (false);
$t24 = $l0; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l5 = ((unpack('V', $__astroCompiler_M, $t24)[1]) + 1) & 0xFFFFFFFF;
$t25 = $l0; $t26 = $l5; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l1 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l1 + 8; if ($t28 < 0 || $t28 + 1 > $__astroCompiler_N) __oob($t28);
$t29 = ((ord($__astroCompiler_M[$t28])) === 255);
if ($t29) { break 1; }
C5584::f5584($l0, ($l1 + 8) & 0xFFFFFFFF);
$t30 = $l0; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$l5 = unpack('V', $__astroCompiler_M, $t30)[1];
} while (false);
$t31 = $l0; $t32 = ($l5 + 1) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 76; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l1 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = ($l1 === 0);
if ($t34) { break 5; }
C5585::f5585($l0, $l1);
break 5;
} while (false);
$t35 = $l0; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$t36 = $l0; $t37 = ((unpack('V', $__astroCompiler_M, $t35)[1]) + 1) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
do {
do {
do {
do {
do {
$t38 = $l1 + 4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l1 = unpack('V', $__astroCompiler_M, $t38)[1];
$t39 = $l1 + 8; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = ord($__astroCompiler_M[$t39]);
if ($t40 === 0) { break 5; } elseif ($t40 === 1) { break 5; } elseif ($t40 === 2) { break 5; } elseif ($t40 === 3) { break 5; } elseif ($t40 === 4) { break 5; } elseif ($t40 === 5) { break 5; } elseif ($t40 === 6) { break 5; } elseif ($t40 === 7) { break 5; } elseif ($t40 === 8) { break 5; } elseif ($t40 === 9) { break 5; } elseif ($t40 === 10) { break 5; } elseif ($t40 === 11) { break 5; } elseif ($t40 === 12) { break 5; } elseif ($t40 === 13) { break 5; } elseif ($t40 === 14) { break 5; } elseif ($t40 === 15) { break 5; } elseif ($t40 === 16) { break 5; } elseif ($t40 === 17) { break 5; } elseif ($t40 === 18) { break 5; } elseif ($t40 === 19) { break 5; } elseif ($t40 === 20) { break 5; } elseif ($t40 === 21) { break 5; } elseif ($t40 === 22) { break 5; } elseif ($t40 === 23) { break 5; } elseif ($t40 === 24) { break 5; } elseif ($t40 === 25) { break 5; } elseif ($t40 === 26) { break 5; } elseif ($t40 === 27) { break 5; } elseif ($t40 === 28) { break 5; } elseif ($t40 === 29) { break 5; } elseif ($t40 === 30) { break 5; } elseif ($t40 === 31) { break 5; } elseif ($t40 === 32) { break 5; } elseif ($t40 === 33) { break 5; } elseif ($t40 === 34) { break 5; } elseif ($t40 === 35) { break 5; } elseif ($t40 === 36) { break 5; } elseif ($t40 === 37) { break 5; } elseif ($t40 === 38) { break 5; } elseif ($t40 === 39) { break 5; } elseif ($t40 === 40) { break 1; } elseif ($t40 === 41) { break 1; } elseif ($t40 === 42) { break 1; } elseif ($t40 === 43) { break 1; } elseif ($t40 === 44) { break 1; } elseif ($t40 === 45) { break 1; } elseif ($t40 === 46) { break 1; } elseif ($t40 === 47) { break 1; } elseif ($t40 === 48) { break 5; } elseif ($t40 === 49) { break 5; } elseif ($t40 === 50) { break 5; } elseif ($t40 === 51) { break 1; } elseif ($t40 === 52) { break 1; } elseif ($t40 === 53) { break 1; } elseif ($t40 === 54) { break 1; } elseif ($t40 === 55) { break 1; } elseif ($t40 === 56) { break 1; } elseif ($t40 === 57) { break 1; } elseif ($t40 === 58) { break 1; } elseif ($t40 === 59) { break 1; } elseif ($t40 === 60) { break 1; } elseif ($t40 === 61) { break 1; } elseif ($t40 === 62) { break 1; } elseif ($t40 === 63) { break 1; } elseif ($t40 === 64) { break 2; } elseif ($t40 === 65) { break 3; } elseif ($t40 === 66) { break 4; } else { break 5; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = $l1 + 12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C5409::f5409($l0, unpack('V', $__astroCompiler_M, $t41)[1], $l0);
break 7;
} while (false);
$t42 = $l1 + 12; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
C5401::f5401($l0, unpack('V', $__astroCompiler_M, $t42)[1]);
break 6;
} while (false);
$t43 = $l1 + 12; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
C5536::f5536($l0, unpack('V', $__astroCompiler_M, $t43)[1]);
break 5;
} while (false);
$t44 = C5586::f5586(($l1 + 8) & 0xFFFFFFFF);
C5404::f5404($l0, $t44);
break 4;
} while (false);
$t45 = $l0; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$t46 = $l0; $t47 = ((unpack('V', $__astroCompiler_M, $t45)[1]) + 1) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
do {
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l3 = unpack('V', $__astroCompiler_M, $t48)[1];
$t49 = $l3 + 8; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$t50 = ((ord($__astroCompiler_M[$t49])) === 31);
if ($t50) { break 1; }
C5469::f5469($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
$t51 = $l2 + 12; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l5 = __mul32((unpack('V', $__astroCompiler_M, $t51)[1]), 88);
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$l1 = unpack('V', $__astroCompiler_M, $t52)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t53 = ($l5 === 0);
if ($t53) { break 2; }
$t54 = $l0; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = $l0; $t56 = ((unpack('V', $__astroCompiler_M, $t54)[1]) + 1) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C5584::f5584($l0, ($l1 + 8) & 0xFFFFFFFF);
C5584::f5584($l0, ($l1 + 44) & 0xFFFFFFFF);
$l5 = ($l5 + 4294967208) & 0xFFFFFFFF;
$l1 = ($l1 + 88) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t57 = $l3 + 60; if ($t57 < 0 || $t57 + 1 > $__astroCompiler_N) __oob($t57);
$t58 = ((ord($__astroCompiler_M[$t57])) === 2);
if ($t58) { break 1; }
$t59 = $l0; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$t60 = $l0; $t61 = ((unpack('V', $__astroCompiler_M, $t59)[1]) + 1) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
} while (false);
$t62 = $l3 + 64; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l1 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = ($l1 === 0);
if ($t63) { break 3; }
C5585::f5585($l0, $l1);
break 3;
} while (false);
$t64 = $l0; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = $l0; $t66 = ((unpack('V', $__astroCompiler_M, $t64)[1]) + 1) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 4; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
C5404::f5404($l0, ((unpack('V', $__astroCompiler_M, $t67)[1]) + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t68 = $l0; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = $l0; $t70 = ((unpack('V', $__astroCompiler_M, $t68)[1]) + 2) & 0xFFFFFFFF; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$__astroCompiler_M[$t69] = chr($t70 & 255); $__astroCompiler_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroCompiler_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroCompiler_M[$t69 + 3] = chr(($t70 >> 24) & 255);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
