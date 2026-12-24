<?php
namespace AstroPHP\Internal\Generated;
final class C442 {
public static function f442($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 36; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 32; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 0);
if ($t5) { break 1; }
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l7 === 0);
if ($t7) { break 1; }
$l8 = ($l0 + 60) & 0xFFFFFFFF;
$l7 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l9 = unpack('V', $__astroPHP_M, $t8)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l21 = $l21;
$l10 = $l10;
$l11 = $l12;
$l13 = $l7;
$l9 = $l9;
$l12 = ($l9 + 4) & 0xFFFFFFFF;
$t9 = $l12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
do {
do {
do {
do {
do {
$t10 = $l9; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ord($__astroPHP_M[$t10]);
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 3; } else { break 1; }
} while (false);
C1576::f1576(($l2 + 8) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF);
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l21 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
C1591::f1591($l2, ((unpack('V', $__astroPHP_M, $t13)[1]) + 8) & 0xFFFFFFFF);
$t14 = $l12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l11 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l11 + 48; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l11 + 44; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l12 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l11 + 56; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l10 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l11 + 52; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l14 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l15 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l16 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l1 + 65; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ((ord($__astroPHP_M[$t21])) === 0);
if ($t22) { break 3; }
$l17 = $l12;
$l18 = $l7;
$l14 = $l14;
$l19 = $l10;
$l21 = $l21;
$l10 = $l15;
$l7 = $l16;
$l12 = 0;
$l11 = 1;
break 4;
} while (false);
$t23 = $l7 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l17 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l7 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l18 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l7 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l14 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l7 + 20; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l19 = unpack('V', $__astroPHP_M, $t26)[1];
$l21 = $l21;
$t27 = $l7 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l10 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l7; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l7 = unpack('V', $__astroPHP_M, $t28)[1];
$l12 = 2;
$t29 = $l1 + 65; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l11 = ord($__astroPHP_M[$t29]);
break 3;
} while (false);
$t30 = $l7 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l17 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l7 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l18 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l7 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l14 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l7 + 20; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l19 = unpack('V', $__astroPHP_M, $t33)[1];
$l21 = $l21;
$l10 = $l10;
$l7 = $l11;
$l12 = 1;
$t34 = $l1 + 65; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$l11 = ord($__astroPHP_M[$t34]);
break 2;
} while (false);
$l17 = $l12;
$l18 = $l7;
$l14 = $l14;
$l19 = $l10;
$l21 = $l21;
$l10 = $l15;
$l7 = $l16;
$l12 = 0;
$t35 = $l11 + 76; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l11 = ord($__astroPHP_M[$t35]);
} while (false);
$l11 = $l11;
$l15 = $l12;
$l12 = $l7;
$l10 = $l10;
$l21 = $l21;
$l19 = $l19;
$l14 = $l14;
$l18 = $l18;
$l17 = $l17;
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l16 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l20 = unpack('V', $__astroPHP_M, $t37)[1];
do {
$t38 = $l0 + 64; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 68; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l7 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ((unpack('V', $__astroPHP_M, $t38)[1]) !== $l7);
if ($t40) { break 1; }
$t41 = C443::f443($l8, $l7, 1);
$l7 = $t41 & 255;
$t42 = ($l7 !== 2);
if ($t42) { break 4; }
} while (false);
$t43 = $l0 + 64; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l7 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l0 + 64; $t45 = ($l7 + 1) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 60; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l7 = ((unpack('V', $__astroPHP_M, $t46)[1]) + (($l7 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t47 = $l7 + 60; $t48 = $l11 & 1; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l7 + 56; $t50 = $l19; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l7 + 52; $t52 = $l14; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l7 + 48; $t54 = $l18; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l7 + 44; $t56 = $l17; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l7 + 36; $t58 = $l21; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l7 + 32; $t60 = $l10; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l7 + 28; $t62 = $l12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l7 + 24; $t64 = $l15; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = $l7 + 20; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l7 + 16; $t68 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l7 + 12; $t70 = $l3; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l7 + 8; $t72 = $l4; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l7 + 4; $t74 = $l16; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l7; $t76 = $l20; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l17 = ($l13 + 4294967288) & 0xFFFFFFFF;
$l7 = $l17;
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l12 = $l12;
$l10 = $l10;
$l21 = $l21;
$t77 = $l17;
if ($t77) { continue 1; }
break;
}
} while (false);
$t78 = $l2 + 45; $t79 = 1; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
$t80 = $l2 + 40; $t81 = $l3; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l2 + 36; $t83 = $l4; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l1 + 65; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$t85 = $l2 + 44; $t86 = ord($__astroPHP_M[$t84]); if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255);
$t87 = $l1; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l2 + 28; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
C441::f441($l0, $l6, $l5, ($l2 + 28) & 0xFFFFFFFF);
$t90 = $l0 + 176; $t91 = 1; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
