<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C5862 {
public static function f5862($l0, $l1) {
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
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
$t0 = $l1 + 116; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = C6175::f6175(unpack('V', $__astroCompiler_M, $t0)[1]);
$t2 = $t1;
if ($t2) { break 1; }
do {
$t3 = C5794::f5794($l1);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l3 = unpack('V', $__astroCompiler_M, $t5)[1];
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$l4 = unpack('V', $__astroCompiler_M, $t6)[1];
$t7 = C716::f716($l3, $l4, 1153504, 9);
$t8 = $t7;
if ($t8) { break 1; }
$t9 = C716::f716($l3, $l4, 1153500, 4);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
} while (false);
$l5 = ($l0 + 8) & 0xFFFFFFFF;
$t11 = $l1 + 104; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l1 + 220; if ($t12 < 0 || $t12 + 4 > $__astroCompiler_N) __oob($t12);
$l4 = unpack('V', $__astroCompiler_M, $t12)[1];
$t13 = $l1 + 224; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l6 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l2 + 36; $t15 = ($l1 + 204) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 32; $t17 = $l6; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 28; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 24; $t21 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$__astroCompiler_M[$t20] = chr($t21 & 255); $__astroCompiler_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroCompiler_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroCompiler_M[$t20 + 3] = chr(($t21 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5839::f5839(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t22 = $l2 + 16; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$l3 = ord($__astroCompiler_M[$t22]);
$t23 = ($l3 === 255);
if ($t23) { break 2; }
$t24 = $l2 + 20; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$l4 = unpack('V', $__astroCompiler_M, $t24)[1];
$t25 = $l2 + 44; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 40; $t28 = $l3; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$__astroCompiler_M[$t27] = chr($t28 & 255);
do {
do {
do {
$t29 = ($l3 > 31);
if ($t29) { break 1; }
$t30 = ($l3 === 26);
if ($t30) { break 2; }
$t31 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 2551185408;
if ($t31) { break 3; }
} while (false);
$t32 = C6131::f6131(($l2 + 40) & 0xFFFFFFFF);
$t33 = $t32;
if ($t33) { break 4; }
continue 3;
} while (false);
$t34 = $l4 + 8; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ord($__astroCompiler_M[$t34]);
if ($t35) { continue 2; }
$t36 = $l4 + 12; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$t37 = C5662::f5662(((unpack('V', $__astroCompiler_M, $t36)[1]) + 8) & 0xFFFFFFFF, $l5);
$t38 = ($t37 === 0);
if ($t38) { continue 2; }
} while (false);
break;
}
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = $l0 + 12; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l0; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 4; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$t43 = C5822::f5822(unpack('V', $__astroCompiler_M, $t39)[1], unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1], unpack('V', $__astroCompiler_M, $t42)[1]);
C5648::f5648($l1, $t43);
break 2;
} while (false);
$t44 = C5842::f5842(($l0 + 8) & 0xFFFFFFFF, 1153588);
$t45 = ($t44 === 0);
if ($t45) { break 1; }
$l3 = ($l1 + 204) & 0xFFFFFFFF;
$t46 = $l1 + 104; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = C5657::f5657($l3, unpack('V', $__astroCompiler_M, $t46)[1]);
$t48 = C6299::f6299($t47);
$l5 = $t48;
$t49 = $l1 + 104; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l4 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l1 + 220; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l6 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l1 + 224; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l7 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = $l2 + 36; $t53 = $l3; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 32; $t55 = $l7; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$__astroCompiler_M[$t54] = chr($t55 & 255); $__astroCompiler_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroCompiler_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroCompiler_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 28; $t57 = $l6; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
$__astroCompiler_M[$t56] = chr($t57 & 255); $__astroCompiler_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroCompiler_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroCompiler_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 24; $t59 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroCompiler_N) __oob($t58);
$__astroCompiler_M[$t58] = chr($t59 & 255); $__astroCompiler_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroCompiler_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroCompiler_M[$t58 + 3] = chr(($t59 >> 24) & 255);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C5839::f5839(($l2 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t60 = $l2 + 8; if ($t60 < 0 || $t60 + 1 > $__astroCompiler_N) __oob($t60);
$l3 = ord($__astroCompiler_M[$t60]);
$t61 = ($l3 === 255);
if ($t61) { break 2; }
$t62 = $l2 + 12; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$l4 = unpack('V', $__astroCompiler_M, $t62)[1];
$t63 = $l2 + 44; $t64 = $l4; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l2 + 40; $t66 = $l3; if ($t65 < 0 || $t65 + 1 > $__astroCompiler_N) __oob($t65);
$__astroCompiler_M[$t65] = chr($t66 & 255);
do {
do {
do {
do {
do {
$t67 = ($l3 + 4294967218) & 0xFFFFFFFF;
if ($t67 === 0) { break 2; } elseif ($t67 === 1) { break 5; } elseif ($t67 === 2) { break 3; } else { break 1; }
} while (false);
$t68 = ($l3 === 68);
if ($t68) { break 6; }
break 4;
} while (false);
$t69 = $l4 + 36; if ($t69 < 0 || $t69 + 1 > $__astroCompiler_N) __oob($t69);
$t70 = ((ord($__astroCompiler_M[$t69])) === 255);
if ($t70) { break 3; }
$t71 = $l4 + 40; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$t72 = ($l5 !== (unpack('V', $__astroCompiler_M, $t71)[1]));
if ($t72) { break 3; }
$t73 = $l0; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = $l0 + 4; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = C5816::f5816(1153596, 23, unpack('V', $__astroCompiler_M, $t73)[1], unpack('V', $__astroCompiler_M, $t74)[1]);
$l3 = $t75;
break 2;
} while (false);
$t76 = $l0; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$t77 = $l0 + 4; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$t78 = C5816::f5816(1153619, 27, unpack('V', $__astroCompiler_M, $t76)[1], unpack('V', $__astroCompiler_M, $t77)[1]);
$l3 = $t78;
} while (false);
C5648::f5648($l1, $l3);
break 3;
} while (false);
$t79 = C6299::f6299(($l2 + 40) & 0xFFFFFFFF);
$l5 = $t79;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
