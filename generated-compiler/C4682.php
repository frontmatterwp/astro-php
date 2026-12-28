<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4682 {
public static function f4682($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l6 = ($__astroCompiler_G0 - 144) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l6;
$t0 = $l6 + 44; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroCompiler_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroCompiler_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 36; $t3 = 4294967296; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
__copy($__astroCompiler_M, ($l6 + 48) & 0xFFFFFFFF, $l3, 72);
$l7 = ($l6 + 56) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t4 = $l6 + 112; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l3 === 0);
if ($t5) { break 2; }
$t6 = $l6 + 112; $t7 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$__astroCompiler_M[$t6] = chr($t7 & 255); $__astroCompiler_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroCompiler_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroCompiler_M[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
do {
do {
do {
do {
$t8 = $l6 + 48; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = unpack('V', $__astroCompiler_M, $t8)[1];
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } elseif ($t9 === 2) { break 3; } else { break 1; }
} while (false);
$t10 = $l6 + 96; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l9 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l6 + 100; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l10 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = $l6 + 62; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l11 = (ord($__astroCompiler_M[$t12])) & 1;
$t13 = $l6 + 60; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l12 = ord($__astroCompiler_M[$t13]);
$l13 = $l12;
$t14 = $l6 + 52; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l14 = unpack('V', $__astroCompiler_M, $t14)[1];
$l3 = $l14;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t15 = $l11;
if ($t15) { break 4; }
C974::f974(($l6 + 16) & 0xFFFFFFFF, $l3, $l9, $l10);
$t16 = $l6 + 16; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l15 = unpack('V', $__astroCompiler_M, $t16)[1];
$t17 = ($l15 === 0);
if ($t17) { break 10; }
$t18 = $l6 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l16 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l6 + 136; $t20 = $l15; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l6 + 140; $t22 = ($l15 + $l16) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
C315::f315(($l6 + 8) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF);
do {
$t23 = $l6 + 8; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$t24 = (((unpack('V', $__astroCompiler_M, $t23)[1]) & 1) === 0);
if ($t24) { break 1; }
$t25 = $l13 & 1;
if ($t25) { break 3; }
$l13 = 1;
$l15 = 1;
do {
$t26 = $l6 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l16 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l16 < 128);
if ($t27) { break 1; }
$l15 = 2;
$t28 = ($l16 < 2048);
if ($t28) { break 1; }
$l15 = (($l16 < 65536)) ? 3 : 4;
} while (false);
$l3 = ($l15 + $l3) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t29 = $l6 + 52; $t30 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l6 + 60; $t32 = $l13 ^ 1; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
$t33 = $l13 & 1;
if ($t33) { break 2; }
$t34 = $l6 + 62; $t35 = 1; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255);
break 4;
} while (false);
$t36 = $l6 + 52; $t37 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l6 + 60; $t39 = 0; if ($t38 < 0 || $t38 + 1 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255);
} while (false);
$t40 = $l6 + 132; $t41 = $l3; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l6 + 128; $t43 = $l3; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l3 = 1;
break 3;
} while (false);
$t44 = $l6 + 52; $t45 = $l14; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l6 + 60; $t47 = $l12; if ($t46 < 0 || $t46 + 1 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255);
} while (false);
$l3 = 0;
} while (false);
$t48 = $l6 + 124; $t49 = $l3; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 3;
} while (false);
do {
$t50 = $l6 + 100; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$l15 = unpack('V', $__astroCompiler_M, $t50)[1];
$t51 = $l6 + 52; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$l3 = unpack('V', $__astroCompiler_M, $t51)[1];
$t52 = ($l15 > $l3);
if ($t52) { break 1; }
$t53 = $l6 + 124; $t54 = 0; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
break 3;
} while (false);
$t55 = $l6 + 60; if ($t55 < 0 || $t55 + 1 > $__astroCompiler_N) __oob($t55);
$t56 = $l6 + 96; if ($t56 < 0 || $t56 + 4 > $__astroCompiler_N) __oob($t56);
C91::f91(($l6 + 24) & 0xFFFFFFFF, ord($__astroCompiler_M[$t55]), ((unpack('V', $__astroCompiler_M, $t56)[1]) + $l3) & 0xFFFFFFFF, ($l15 - $l3) & 0xFFFFFFFF);
$l13 = 0;
do {
$t57 = $l6 + 24; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ((unpack('V', $__astroCompiler_M, $t57)[1]) !== 1);
if ($t58) { break 1; }
$t59 = $l6 + 28; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$l3 = ((unpack('V', $__astroCompiler_M, $t59)[1]) + $l3) & 0xFFFFFFFF;
$t60 = $l6 + 128; $t61 = $l3; if ($t60 < 0 || $t60 + 4 > $__astroCompiler_N) __oob($t60);
$__astroCompiler_M[$t60] = chr($t61 & 255); $__astroCompiler_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroCompiler_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroCompiler_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$l13 = 1;
$l15 = ($l3 + 1) & 0xFFFFFFFF;
$t62 = $l6 + 132; $t63 = $l15; if ($t62 < 0 || $t62 + 4 > $__astroCompiler_N) __oob($t62);
$__astroCompiler_M[$t62] = chr($t63 & 255); $__astroCompiler_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroCompiler_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroCompiler_M[$t62 + 3] = chr(($t63 >> 24) & 255);
} while (false);
$t64 = $l6 + 124; $t65 = $l13; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l6 + 52; $t67 = $l15; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$__astroCompiler_M[$t66] = chr($t67 & 255); $__astroCompiler_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroCompiler_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroCompiler_M[$t66 + 3] = chr(($t67 >> 24) & 255);
break 2;
} while (false);
$t68 = $l6 + 108; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$l3 = unpack('V', $__astroCompiler_M, $t68)[1];
$t69 = $l6 + 104; if ($t69 < 0 || $t69 + 4 > $__astroCompiler_N) __oob($t69);
$l15 = unpack('V', $__astroCompiler_M, $t69)[1];
$t70 = $l6 + 100; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$l13 = unpack('V', $__astroCompiler_M, $t70)[1];
$t71 = $l6 + 96; if ($t71 < 0 || $t71 + 4 > $__astroCompiler_N) __oob($t71);
$l16 = unpack('V', $__astroCompiler_M, $t71)[1];
do {
$t72 = $l6 + 84; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = ((unpack('V', $__astroCompiler_M, $t72)[1]) === 4294967295);
if ($t73) { break 1; }
C4683::f4683(($l6 + 124) & 0xFFFFFFFF, $l7, $l16, $l13, $l15, $l3, 0);
break 2;
} while (false);
C4683::f4683(($l6 + 124) & 0xFFFFFFFF, $l7, $l16, $l13, $l15, $l3, 1);
} while (false);
$t74 = $l6 + 124; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$t75 = ((unpack('V', $__astroCompiler_M, $t74)[1]) === 0);
if ($t75) { break 3; }
$t76 = $l6 + 128; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$l3 = ((unpack('V', $__astroCompiler_M, $t76)[1]) - $l8) & 0xFFFFFFFF;
$l15 = ($l1 + $l8) & 0xFFFFFFFF;
$t77 = $l6 + 132; if ($t77 < 0 || $t77 + 4 > $__astroCompiler_N) __oob($t77);
$l8 = unpack('V', $__astroCompiler_M, $t77)[1];
C11747::f11747(($l6 + 36) & 0xFFFFFFFF, $l15, $l3);
$t78 = ($l5 === 0);
if ($t78) { continue 2; }
$t79 = C7181::f7181(($l6 + 36) & 0xFFFFFFFF);
C3499::f3499($t79, $l4, $l5);
continue 2;
} while (false);
break;
}
C11805::f11805($l9, $l10, $l3, $l10, 1142268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11747::f11747(($l6 + 36) & 0xFFFFFFFF, ($l1 + $l8) & 0xFFFFFFFF, ($l2 - $l8) & 0xFFFFFFFF);
$t80 = $l6 + 44; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$t81 = $l0 + 8; $t82 = unpack('V', $__astroCompiler_M, $t80)[1]; if ($t81 < 0 || $t81 + 4 > $__astroCompiler_N) __oob($t81);
$__astroCompiler_M[$t81] = chr($t82 & 255); $__astroCompiler_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroCompiler_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroCompiler_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l6 + 36; if ($t83 < 0 || $t83 + 8 > $__astroCompiler_N) __oob($t83);
$t84 = $l0; $t85 = unpack('P', $__astroCompiler_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroCompiler_N) __oob($t84);
__st64($__astroCompiler_M, $t84, $t85);
$__astroCompiler_G0 = ($l6 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
