<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11126 {
public static function f11126($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$l4 = 1;
do {
do {
do {
$t3 = $l3;
if ($t3 === 0) { break 5; } elseif ($t3 === 1) { break 3; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 1; } else { break 5; }
} while (false);
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l3 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l3 !== (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 3; }
$l4 = 0;
$t7 = $l0 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$t9 = C11138::f11138(unpack('V', $__astroCompiler_M, $t7)[1], unpack('V', $__astroCompiler_M, $t8)[1], $l3);
$t10 = ($t9 === 0);
if ($t10) { break 4; }
$t11 = $l0 + 16; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = $l1 + 16; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$l4 = (int)(((ord($__astroCompiler_M[$t11])) === (ord($__astroCompiler_M[$t12]))));
break 4;
} while (false);
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l0 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l0; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$l4 = unpack('V', $__astroCompiler_M, $t14)[1];
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l1 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = ($l4 !== (unpack('V', $__astroCompiler_M, $t16)[1]));
if ($t17) { break 2; }
do {
do {
do {
do {
do {
do {
do {
$t18 = $l4;
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 2; } elseif ($t18 === 2) { break 3; } elseif ($t18 === 3) { break 4; } elseif ($t18 === 4) { break 5; } elseif ($t18 === 5) { break 6; } elseif ($t18 === 6) { break 7; } else { break 1; }
} while (false);
$t19 = $l2 + 24; $t20 = ($l0 + 4) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 28; $t22 = ($l1 + 4) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = C11198::f11198(($l2 + 24) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t23;
break 9;
} while (false);
$t24 = $l2 + 24; $t25 = ($l0 + 4) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroCompiler_N) __oob($t24);
$__astroCompiler_M[$t24] = chr($t25 & 255); $__astroCompiler_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroCompiler_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroCompiler_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 28; $t27 = ($l1 + 4) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = C11198::f11198(($l2 + 24) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t28;
break 8;
} while (false);
$t29 = $l2 + 24; $t30 = ($l0 + 4) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 28; $t32 = ($l1 + 4) & 0xFFFFFFFF; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = C11200::f11200(($l2 + 24) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t33;
break 7;
} while (false);
$t34 = $l2 + 24; $t35 = ($l0 + 4) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 28; $t37 = ($l1 + 4) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = C11200::f11200(($l2 + 24) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t38;
break 6;
} while (false);
$t39 = $l2 + 24; $t40 = ($l0 + 4) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 28; $t42 = ($l1 + 4) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = C11197::f11197(($l2 + 24) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t43;
break 5;
} while (false);
$t44 = $l2 + 24; $t45 = ($l0 + 4) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
$__astroCompiler_M[$t44] = chr($t45 & 255); $__astroCompiler_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroCompiler_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroCompiler_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2 + 28; $t47 = ($l1 + 4) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$__astroCompiler_M[$t46] = chr($t47 & 255); $__astroCompiler_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroCompiler_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroCompiler_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = C11197::f11197(($l2 + 24) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t48;
break 4;
} while (false);
$l4 = 0;
$t49 = $l0 + 4; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$l3 = unpack('V', $__astroCompiler_M, $t49)[1];
$t50 = $l1 + 4; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$t51 = (((int)(($l3 !== 4294967295))) === ((int)(((unpack('V', $__astroCompiler_M, $t50)[1]) === 4294967295))));
if ($t51) { break 3; }
do {
$t52 = ($l3 === 4294967295);
if ($t52) { break 1; }
$t53 = $l2 + 8; $t54 = ($l0 + 4) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroCompiler_N) __oob($t53);
$__astroCompiler_M[$t53] = chr($t54 & 255); $__astroCompiler_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroCompiler_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroCompiler_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l2 + 12; $t56 = ($l0 + 20) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l2 + 16; $t58 = ($l0 + 36) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$__astroCompiler_M[$t57] = chr($t58 & 255); $__astroCompiler_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroCompiler_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroCompiler_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l2 + 20; $t60 = ($l1 + 4) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l2 + 24; $t62 = ($l1 + 20) & 0xFFFFFFFF; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l2 + 28; $t64 = ($l1 + 36) & 0xFFFFFFFF; if ($t63 < 0 || $t63 + 4 > $__astroCompiler_N) __oob($t63);
$__astroCompiler_M[$t63] = chr($t64 & 255); $__astroCompiler_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroCompiler_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroCompiler_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$l4 = 0;
$t65 = C11201::f11201(($l2 + 8) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF);
$t66 = ($t65 === 0);
if ($t66) { break 4; }
$t67 = $l0 + 48; if ($t67 < 0 || $t67 + 4 > $__astroCompiler_N) __oob($t67);
$t68 = $l1 + 48; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$t69 = ((unpack('g', $__astroCompiler_M, $t67)[1]) != (unpack('g', $__astroCompiler_M, $t68)[1]));
if ($t69) { break 4; }
$t70 = C11201::f11201(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t71 = ($t70 === 0);
if ($t71) { break 4; }
$t72 = $l0 + 52; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$t73 = $l1 + 52; if ($t73 < 0 || $t73 + 4 > $__astroCompiler_N) __oob($t73);
$t74 = ((unpack('g', $__astroCompiler_M, $t72)[1]) != (unpack('g', $__astroCompiler_M, $t73)[1]));
if ($t74) { break 4; }
$t75 = C11193::f11193(($l2 + 16) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t75;
break 4;
} while (false);
$t76 = $l2 + 8; $t77 = ($l0 + 8) & 0xFFFFFFFF; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l2 + 12; $t79 = ($l0 + 24) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroCompiler_N) __oob($t78);
$__astroCompiler_M[$t78] = chr($t79 & 255); $__astroCompiler_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroCompiler_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroCompiler_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l2 + 16; $t81 = ($l0 + 40) & 0xFFFFFFFF; if ($t80 < 0 || $t80 + 4 > $__astroCompiler_N) __oob($t80);
$__astroCompiler_M[$t80] = chr($t81 & 255); $__astroCompiler_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroCompiler_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroCompiler_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l2 + 20; $t83 = ($l1 + 8) & 0xFFFFFFFF; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$__astroCompiler_M[$t82] = chr($t83 & 255); $__astroCompiler_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroCompiler_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroCompiler_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l2 + 24; $t85 = ($l1 + 24) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l2 + 28; $t87 = ($l1 + 40) & 0xFFFFFFFF; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$__astroCompiler_M[$t86] = chr($t87 & 255); $__astroCompiler_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroCompiler_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroCompiler_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$l4 = 0;
$t88 = C11201::f11201(($l2 + 8) & 0xFFFFFFFF, ($l2 + 20) & 0xFFFFFFFF);
$t89 = ($t88 === 0);
if ($t89) { break 3; }
$t90 = C11201::f11201(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t91 = ($t90 === 0);
if ($t91) { break 3; }
$t92 = C11193::f11193(($l2 + 16) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF);
$l4 = $t92;
break 3;
} while (false);
$t93 = C7497::f7497(($l0 + 4) & 0xFFFFFFFF, ($l1 + 4) & 0xFFFFFFFF);
$l4 = $t93;
break 2;
} while (false);
$l4 = 0;
} while (false);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
