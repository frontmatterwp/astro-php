<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5462 {
public static function f5462($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
do {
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
do {
do {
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
$t1 = ord($__astroCompiler_M[$t0]);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 7; } elseif ($t1 === 6) { break 8; } elseif ($t1 === 7) { break 9; } elseif ($t1 === 8) { break 10; } elseif ($t1 === 9) { break 11; } elseif ($t1 === 10) { break 12; } elseif ($t1 === 11) { break 13; } elseif ($t1 === 12) { break 14; } elseif ($t1 === 13) { break 15; } elseif ($t1 === 14) { break 16; } elseif ($t1 === 15) { break 17; } elseif ($t1 === 16) { break 18; } elseif ($t1 === 17) { break 19; } elseif ($t1 === 18) { break 1; } elseif ($t1 === 19) { break 1; } elseif ($t1 === 20) { break 1; } elseif ($t1 === 21) { break 1; } elseif ($t1 === 22) { break 1; } elseif ($t1 === 23) { break 1; } elseif ($t1 === 24) { break 1; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 1; } elseif ($t1 === 27) { break 1; } elseif ($t1 === 28) { break 1; } elseif ($t1 === 29) { break 1; } elseif ($t1 === 30) { break 1; } elseif ($t1 === 31) { break 1; } elseif ($t1 === 32) { break 21; } elseif ($t1 === 33) { break 21; } elseif ($t1 === 34) { break 21; } elseif ($t1 === 35) { break 21; } elseif ($t1 === 36) { break 21; } elseif ($t1 === 37) { break 21; } elseif ($t1 === 38) { break 21; } elseif ($t1 === 39) { break 21; } elseif ($t1 === 40) { break 21; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 1; } elseif ($t1 === 49) { break 1; } elseif ($t1 === 50) { break 1; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 22; } elseif ($t1 === 65) { break 22; } elseif ($t1 === 66) { break 22; } elseif ($t1 === 67) { break 22; } elseif ($t1 === 68) { break 22; } elseif ($t1 === 69) { break 22; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
C5463::f5463($l0, unpack('V', $__astroCompiler_M, $t2)[1]);
break 21;
} while (false);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l0; $t6 = ($l3 + 1) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$__astroCompiler_M[$t5] = chr($t6 & 255); $__astroCompiler_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroCompiler_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroCompiler_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 16; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ((unpack('V', $__astroCompiler_M, $t7)[1]) === 0);
if ($t8) { break 20; }
$t9 = $l0; $t10 = ($l3 + 2) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$__astroCompiler_M[$t9] = chr($t10 & 255); $__astroCompiler_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroCompiler_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroCompiler_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 20;
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l1 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l0; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l3 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l0; $t14 = ($l3 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 16; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = ((unpack('V', $__astroCompiler_M, $t15)[1]) === 0);
if ($t16) { break 19; }
$t17 = $l0; $t18 = ($l3 + 2) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 19;
} while (false);
$t19 = $l0; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$t20 = $l0; $t21 = ((unpack('V', $__astroCompiler_M, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 18;
} while (false);
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l1 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = $l0; $t25 = ((unpack('V', $__astroCompiler_M, $t23)[1]) + 1) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
C5462::f5462($l0, ($l1 + 8) & 0xFFFFFFFF);
C5404::f5404($l0, ($l1 + 16) & 0xFFFFFFFF);
break 17;
} while (false);
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$t27 = $l0; $t28 = ((unpack('V', $__astroCompiler_M, $t26)[1]) + 1) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255); $__astroCompiler_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroCompiler_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroCompiler_M[$t27 + 3] = chr(($t28 >> 24) & 255);
break 16;
} while (false);
$t29 = $l1 + 4; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l1 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l0; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$t31 = $l0; $t32 = ((unpack('V', $__astroCompiler_M, $t30)[1]) + 1) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C5404::f5404($l0, ($l1 + 8) & 0xFFFFFFFF);
break 15;
} while (false);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l1 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l0; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$t35 = $l0; $t36 = ((unpack('V', $__astroCompiler_M, $t34)[1]) + 1) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0 + 4; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$t38 = $l0 + 4; $t39 = ((unpack('V', $__astroCompiler_M, $t37)[1]) + 1) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C5464::f5464($l0, ($l1 + 8) & 0xFFFFFFFF);
C5404::f5404($l0, ($l1 + 16) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 11;
} while (false);
$t40 = $l1 + 4; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$l1 = unpack('V', $__astroCompiler_M, $t40)[1];
$t41 = $l0; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l0; $t43 = ((unpack('V', $__astroCompiler_M, $t41)[1]) + 1) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0 + 4; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$t45 = $l0 + 4; $t46 = ((unpack('V', $__astroCompiler_M, $t44)[1]) + 1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
C5464::f5464($l0, ($l1 + 8) & 0xFFFFFFFF);
C5404::f5404($l0, ($l1 + 16) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 10;
} while (false);
$t47 = $l1 + 4; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$l1 = unpack('V', $__astroCompiler_M, $t47)[1];
$t48 = $l0; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$t49 = $l0; $t50 = ((unpack('V', $__astroCompiler_M, $t48)[1]) + 1) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255); $__astroCompiler_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroCompiler_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroCompiler_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l0 + 4; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$t52 = $l0 + 4; $t53 = ((unpack('V', $__astroCompiler_M, $t51)[1]) + 1) & 0xFFFFFFFF; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
do {
$t54 = $l1 + 8; if ($t54 < 0 || $t54 + 1 > $__astroCompiler_N) __oob($t54);
$l3 = ord($__astroCompiler_M[$t54]);
$t55 = ($l3 === 255);
if ($t55) { break 1; }
do {
$t56 = ($l3 !== 64);
if ($t56) { break 1; }
$t57 = $l1 + 12; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
C5465::f5465($l0, unpack('V', $__astroCompiler_M, $t57)[1]);
break 2;
} while (false);
$t58 = C5466::f5466(($l1 + 8) & 0xFFFFFFFF);
C5404::f5404($l0, $t58);
} while (false);
do {
$t59 = $l1 + 16; if ($t59 < 0 || $t59 + 1 > $__astroCompiler_N) __oob($t59);
$t60 = ((ord($__astroCompiler_M[$t59])) === 255);
if ($t60) { break 1; }
C5404::f5404($l0, ($l1 + 16) & 0xFFFFFFFF);
} while (false);
do {
$t61 = $l1 + 24; if ($t61 < 0 || $t61 + 1 > $__astroCompiler_N) __oob($t61);
$t62 = ((ord($__astroCompiler_M[$t61])) === 255);
if ($t62) { break 1; }
C5404::f5404($l0, ($l1 + 24) & 0xFFFFFFFF);
} while (false);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 9;
} while (false);
$t63 = $l1 + 4; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$l3 = unpack('V', $__astroCompiler_M, $t63)[1];
$t64 = $l0; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$t65 = $l0; $t66 = ((unpack('V', $__astroCompiler_M, $t64)[1]) + 1) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255); $__astroCompiler_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroCompiler_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroCompiler_M[$t65 + 3] = chr(($t66 >> 24) & 255);
C5404::f5404($l0, ($l3 + 8) & 0xFFFFFFFF);
C5462::f5462($l0, ($l3 + 16) & 0xFFFFFFFF);
$l1 = ($l3 + 24) & 0xFFFFFFFF;
$t67 = $l3 + 24; if ($t67 < 0 || $t67 + 1 > $__astroCompiler_N) __oob($t67);
$t68 = ((ord($__astroCompiler_M[$t67])) !== 255);
if ($t68) { continue 8; }
break 11;
} while (false);
$t69 = $l1 + 4; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l1 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l0; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$t71 = $l0; $t72 = ((unpack('V', $__astroCompiler_M, $t70)[1]) + 2) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$__astroCompiler_M[$t71] = chr($t72 & 255); $__astroCompiler_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroCompiler_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroCompiler_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$l1 = ($l1 + 32) & 0xFFFFFFFF;
continue 7;
} while (false);
$t73 = $l1 + 4; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$l1 = unpack('V', $__astroCompiler_M, $t73)[1];
$t74 = $l0; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = $l0; $t76 = ((unpack('V', $__astroCompiler_M, $t74)[1]) + 1) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroCompiler_N) __oob($t75);
$__astroCompiler_M[$t75] = chr($t76 & 255); $__astroCompiler_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroCompiler_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroCompiler_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 8; if ($t77 < 0 || $t77 + 1 > $__astroCompiler_N) __oob($t77);
$t78 = ((ord($__astroCompiler_M[$t77])) === 255);
if ($t78) { break 9; }
C5404::f5404($l0, ($l1 + 8) & 0xFFFFFFFF);
break 9;
} while (false);
$t79 = $l1 + 4; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l1 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = $l0; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l0; $t82 = ((unpack('V', $__astroCompiler_M, $t80)[1]) + 1) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
C5404::f5404($l0, ($l1 + 8) & 0xFFFFFFFF);
$t83 = $l0 + 4; if ($t83 < 0 || $t83 + 4 > $__astroCompiler_N) __oob($t83);
$t84 = $l0 + 4; $t85 = ((unpack('V', $__astroCompiler_M, $t83)[1]) + 1) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
C5931::f5931(($l2 + 8) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t86 = $l2 + 12; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l3 = __mul32((unpack('V', $__astroCompiler_M, $t86)[1]), 36);
$t87 = $l2 + 8; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$l1 = ((unpack('V', $__astroCompiler_M, $t87)[1]) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t88 = ($l3 === 0);
if ($t88) { break 9; }
$t89 = $l0; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$t90 = $l0; $t91 = ((unpack('V', $__astroCompiler_M, $t89)[1]) + 1) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroCompiler_N) __oob($t90);
$__astroCompiler_M[$t90] = chr($t91 & 255); $__astroCompiler_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroCompiler_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroCompiler_M[$t90 + 3] = chr(($t91 >> 24) & 255);
do {
$t92 = $l1; if ($t92 < 0 || $t92 + 1 > $__astroCompiler_N) __oob($t92);
$t93 = ((ord($__astroCompiler_M[$t92])) === 255);
if ($t93) { break 1; }
C5404::f5404($l0, $l1);
} while (false);
C5407::f5407($l0, ($l1 + 8) & 0xFFFFFFFF);
$l3 = ($l3 + 4294967260) & 0xFFFFFFFF;
$l1 = ($l1 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t94 = $l1 + 4; if ($t94 < 0 || $t94 + 4 > $__astroCompiler_N) __oob($t94);
$l1 = unpack('V', $__astroCompiler_M, $t94)[1];
$t95 = $l0; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$t96 = $l0; $t97 = ((unpack('V', $__astroCompiler_M, $t95)[1]) + 1) & 0xFFFFFFFF; if ($t96 < 0 || $t96 + 4 > $__astroCompiler_N) __oob($t96);
$__astroCompiler_M[$t96] = chr($t97 & 255); $__astroCompiler_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroCompiler_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroCompiler_M[$t96 + 3] = chr(($t97 >> 24) & 255);
C5404::f5404($l0, ($l1 + 8) & 0xFFFFFFFF);
break 7;
} while (false);
$t98 = $l1 + 4; if ($t98 < 0 || $t98 + 4 > $__astroCompiler_N) __oob($t98);
$l1 = unpack('V', $__astroCompiler_M, $t98)[1];
$t99 = $l0; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$t100 = $l0; $t101 = ((unpack('V', $__astroCompiler_M, $t99)[1]) + 1) & 0xFFFFFFFF; if ($t100 < 0 || $t100 + 4 > $__astroCompiler_N) __oob($t100);
$__astroCompiler_M[$t100] = chr($t101 & 255); $__astroCompiler_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroCompiler_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroCompiler_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1 + 8; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
C5463::f5463($l0, unpack('V', $__astroCompiler_M, $t102)[1]);
do {
$t103 = $l1 + 12; if ($t103 < 0 || $t103 + 4 > $__astroCompiler_N) __oob($t103);
$l3 = unpack('V', $__astroCompiler_M, $t103)[1];
$t104 = ($l3 === 0);
if ($t104) { break 1; }
$t105 = $l0; if ($t105 < 0 || $t105 + 4 > $__astroCompiler_N) __oob($t105);
$l4 = unpack('V', $__astroCompiler_M, $t105)[1];
$t106 = $l0; $t107 = ($l4 + 1) & 0xFFFFFFFF; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l0 + 4; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$t109 = $l0 + 4; $t110 = ((unpack('V', $__astroCompiler_M, $t108)[1]) + 1) & 0xFFFFFFFF; if ($t109 < 0 || $t109 + 4 > $__astroCompiler_N) __oob($t109);
$__astroCompiler_M[$t109] = chr($t110 & 255); $__astroCompiler_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroCompiler_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroCompiler_M[$t109 + 3] = chr(($t110 >> 24) & 255);
do {
$t111 = $l3 + 16; if ($t111 < 0 || $t111 + 1 > $__astroCompiler_N) __oob($t111);
$t112 = ((ord($__astroCompiler_M[$t111])) === 255);
if ($t112) { break 1; }
$t113 = $l0; $t114 = ($l4 + 2) & 0xFFFFFFFF; if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
C5467::f5467($l0, ($l3 + 16) & 0xFFFFFFFF);
$t115 = $l3 + 24; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$l4 = unpack('V', $__astroCompiler_M, $t115)[1];
$t116 = ($l4 === 0);
if ($t116) { break 1; }
C5410::f5410($l0, $l4);
} while (false);
$t117 = $l3 + 32; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
C5463::f5463($l0, unpack('V', $__astroCompiler_M, $t117)[1]);
} while (false);
$t118 = $l1 + 16; if ($t118 < 0 || $t118 + 4 > $__astroCompiler_N) __oob($t118);
$l1 = unpack('V', $__astroCompiler_M, $t118)[1];
$t119 = ($l1 === 0);
if ($t119) { break 6; }
C5463::f5463($l0, $l1);
break 6;
} while (false);
$t120 = $l1 + 4; if ($t120 < 0 || $t120 + 4 > $__astroCompiler_N) __oob($t120);
$l1 = unpack('V', $__astroCompiler_M, $t120)[1];
$t121 = $l0; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$t122 = $l0; $t123 = ((unpack('V', $__astroCompiler_M, $t121)[1]) + 1) & 0xFFFFFFFF; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
C5404::f5404($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 2;
} while (false);
$t124 = $l1 + 4; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$l1 = unpack('V', $__astroCompiler_M, $t124)[1];
$t125 = $l0; if ($t125 < 0 || $t125 + 4 > $__astroCompiler_N) __oob($t125);
$t126 = $l0; $t127 = ((unpack('V', $__astroCompiler_M, $t125)[1]) + 1) & 0xFFFFFFFF; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$__astroCompiler_M[$t126] = chr($t127 & 255); $__astroCompiler_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroCompiler_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroCompiler_M[$t126 + 3] = chr(($t127 >> 24) & 255);
C5404::f5404($l0, ($l1 + 8) & 0xFFFFFFFF);
$t128 = $l0 + 4; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$t129 = $l0 + 4; $t130 = ((unpack('V', $__astroCompiler_M, $t128)[1]) + 1) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroCompiler_N) __oob($t129);
$__astroCompiler_M[$t129] = chr($t130 & 255); $__astroCompiler_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroCompiler_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroCompiler_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t131 = C5468::f5468($l1);
C5469::f5469($l0, $t131);
break 2;
} while (false);
$t132 = C5470::f5470($l1);
C5471::f5471($l0, $t132);
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
