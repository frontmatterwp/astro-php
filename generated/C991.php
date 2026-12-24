<?php
namespace AstroPHP\Internal\Generated;
final class C991 {
public static function f991($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$l5 = 0;
do {
$t0 = C1939::f1939((float)$l3);
$l14 = ceil((($t0 * ((float)$l2)) * (0.03125)));
$t1 = (((int)(($l14 > (-1.0)))) === 0);
if ($t1) { break 1; }
$l5 = 0;
$t2 = (((int)(($l14 < (4294967296.0)))) === 0);
if ($t2) { break 1; }
$l5 = __trunc_u32($l14);
} while (false);
do {
do {
$l6 = $l5;
$t3 = ($l6 > 1073741823);
if ($t3) { break 1; }
$l7 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t4 = ($l7 > 2147483644);
if ($t4) { break 1; }
do {
do {
$t5 = $l7;
if ($t5) { break 1; }
$l5 = 4;
$l8 = 0;
break 2;
} while (false);
C87::f87();
$l5 = $l7;
$l8 = 4;
$l9 = 1;
$t6 = C83::f83($l7, 4);
$l7 = $t6;
$t7 = ($l7 === 0);
if ($t7) { break 3; }
$l5 = $l7;
$l8 = $l6;
} while (false);
$l9 = 0;
break 2;
} while (false);
$l8 = 0;
$l9 = 1;
} while (false);
$l10 = $l8;
$l5 = $l5;
do {
$t8 = $l9;
if ($t8) { break 1; }
$t9 = $l4 + 12; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = $l10; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
do {
$l5 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t15 = $l5 + 1106572; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l11 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = ($l11 === 0);
if ($t16) { break 1; }
$t17 = $l5 + 1106568; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l15 = unpack('V', $__astroPHP_M, $t17)[1];
$l5 = __remu($l2, $l11);
$l12 = ($l5) ? $l5 : $l11;
$t18 = ($l2 < $l12);
if ($t18) { break 2; }
$l13 = $l12 & 3;
$l8 = 0;
$l9 = 0;
do {
do {
$t19 = ($l12 < 4);
if ($t19) { break 1; }
$l7 = $l12 & 4294967292;
$l8 = 0;
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l8;
$l9 = ($l6 + 4) & 0xFFFFFFFF;
$l8 = $l9;
$t20 = __mul32($l5, $l3);
$l5 = ($l1 + $l6) & 0xFFFFFFFF;
$t21 = $l5; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = (($l5 + 1) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = (($l5 + 2) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (($l5 + 3) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l6 = ((__mul32((((__mul32((((__mul32((($t20 + (ord($__astroPHP_M[$t21]))) & 0xFFFFFFFF), $l3)) + (ord($__astroPHP_M[$t22]))) & 0xFFFFFFFF), $l3)) + (ord($__astroPHP_M[$t23]))) & 0xFFFFFFFF), $l3)) + (ord($__astroPHP_M[$t24]))) & 0xFFFFFFFF;
$l5 = $l6;
$t25 = ($l7 !== $l9);
if ($t25) { continue 1; }
break;
}
$l8 = $l9;
$l9 = $l6;
$l7 = $l6;
$t26 = ($l13 === 0);
if ($t26) { break 2; }
} while (false);
$l5 = $l13;
$l8 = ($l1 + $l8) & 0xFFFFFFFF;
$l9 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$l7 = $l8;
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$t27 = $l7; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l7 = ((__mul32($l9, $l3)) + (ord($__astroPHP_M[$t27]))) & 0xFFFFFFFF;
$l9 = $l7;
$l7 = $l7;
$t28 = $l6;
if ($t28) { continue 1; }
break;
}
} while (false);
$l5 = $l7;
do {
$t29 = $l10;
if ($t29) { break 1; }
C976::f976(($l4 + 4) & 0xFFFFFFFF);
} while (false);
$t30 = $l4 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = (unpack('V', $__astroPHP_M, $t30)[1]); $t32 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l4 + 12; $t34 = 1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l8 = ($l1 + $l12) & 0xFFFFFFFF;
$l9 = ($l2 - $l12) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
do {
do {
$l5 = $l9;
$t35 = $l5;
if ($t35) { break 1; }
$l9 = $l8;
$l5 = 0;
$l8 = 0;
break 2;
} while (false);
$l6 = (($l5 < $l11)) ? $l5 : $l11;
$l9 = ($l8 + $l6) & 0xFFFFFFFF;
$l5 = ($l5 - $l6) & 0xFFFFFFFF;
$l6 = $l6;
$l8 = $l8;
} while (false);
$l7 = $l6;
$l12 = $l5;
$l2 = $l9;
do {
do {
do {
$l1 = $l8;
$t36 = ($l1 === 0);
if ($t36) { break 1; }
$t37 = $l4 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l5 = unpack('V', $__astroPHP_M, $t37)[1];
$l8 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
do {
do {
$t38 = ($l5 === 0);
if ($t38) { break 1; }
$t39 = $l4 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l9 = ((((unpack('V', $__astroPHP_M, $t39)[1]) + $l8) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t40 = ($l9 === 0);
if ($t40) { break 1; }
$t41 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ((unpack('V', $__astroPHP_M, $t41)[1]) === 0);
if ($t42) { break 2; }
} while (false);
do {
$t43 = $l4 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l5 !== (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C976::f976(($l4 + 4) & 0xFFFFFFFF);
} while (false);
$t45 = $l4 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (((unpack('V', $__astroPHP_M, $t45)[1]) + $l8) & 0xFFFFFFFF); $t47 = 0; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l4 + 12; $t49 = ($l5 + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
do {
$t50 = $l4 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l5 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = ($l5 === 0);
if ($t51) { break 1; }
$t52 = $l4 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l9 = unpack('V', $__astroPHP_M, $t52)[1];
$l5 = (($l5 + 4294967295) & 0xFFFFFFFF) & 1073741823;
$l8 = ($l5 + 1) & 0xFFFFFFFF;
$l10 = $l8 & 3;
do {
do {
$t53 = ($l5 >= 3);
if ($t53) { break 1; }
$l5 = $l9;
$l16 = 0;
break 2;
} while (false);
$l8 = $l8 & 2147483644;
$l5 = $l9;
$l16 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t54 = $l5; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l16 = __add64((__mul64((unpack('V', $__astroPHP_M, $t54)[1]), $l15)), $l16);
$t55 = $l5; $t56 = $l16; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$l9 = ($l5 + 4) & 0xFFFFFFFF;
$t57 = $l9; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l16 = __add64((__mul64((unpack('V', $__astroPHP_M, $t57)[1]), $l15)), (__shru64($l16, 32)));
$t58 = $l9; $t59 = $l16; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$l9 = ($l5 + 8) & 0xFFFFFFFF;
$t60 = $l9; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l16 = __add64((__mul64((unpack('V', $__astroPHP_M, $t60)[1]), $l15)), (__shru64($l16, 32)));
$t61 = $l9; $t62 = $l16; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$l9 = ($l5 + 12) & 0xFFFFFFFF;
$t63 = $l9; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l16 = __add64((__mul64((unpack('V', $__astroPHP_M, $t63)[1]), $l15)), (__shru64($l16, 32)));
$t64 = $l9; $t65 = $l16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l9 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l8 = $l9;
$l6 = ($l5 + 16) & 0xFFFFFFFF;
$l5 = $l6;
$l17 = __shru64($l16, 32);
$l16 = $l17;
$t66 = $l9;
if ($t66) { continue 1; }
break;
}
$l5 = $l6;
$l16 = $l17;
$t67 = ($l10 === 0);
if ($t67) { break 2; }
} while (false);
$l8 = $l10;
$l5 = $l5;
$l16 = $l16;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t68 = $l5; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l16 = __add64((__mul64((unpack('V', $__astroPHP_M, $t68)[1]), $l15)), $l16);
$t69 = $l5; $t70 = $l16; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l8 = $l9;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l16 = __shru64($l16, 32);
$t71 = $l9;
if ($t71) { continue 1; }
break;
}
} while (false);
$l10 = $l7 & 3;
$l8 = 0;
$l9 = 0;
do {
do {
$t72 = ((($l7 + 4294967295) & 0xFFFFFFFF) < 3);
if ($t72) { break 1; }
$l7 = $l7 & 4294967292;
$l9 = 0;
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l9;
$l8 = ($l6 + 4) & 0xFFFFFFFF;
$l9 = $l8;
$t73 = __mul32($l5, $l3);
$l5 = ($l1 + $l6) & 0xFFFFFFFF;
$t74 = $l5; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$t75 = (($l5 + 1) & 0xFFFFFFFF); if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$t76 = (($l5 + 2) & 0xFFFFFFFF); if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$t77 = (($l5 + 3) & 0xFFFFFFFF); if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$l6 = ((__mul32((((__mul32((((__mul32((($t73 + (ord($__astroPHP_M[$t74]))) & 0xFFFFFFFF), $l3)) + (ord($__astroPHP_M[$t75]))) & 0xFFFFFFFF), $l3)) + (ord($__astroPHP_M[$t76]))) & 0xFFFFFFFF), $l3)) + (ord($__astroPHP_M[$t77]))) & 0xFFFFFFFF;
$l5 = $l6;
$t78 = ($l7 !== $l8);
if ($t78) { continue 1; }
break;
}
$l8 = $l8;
$l9 = $l6;
$l7 = $l6;
$t79 = ($l10 === 0);
if ($t79) { break 2; }
} while (false);
$l5 = $l10;
$l8 = ($l1 + $l8) & 0xFFFFFFFF;
$l9 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$l7 = $l8;
$l8 = ($l7 + 1) & 0xFFFFFFFF;
$t80 = $l7; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$l7 = ((__mul32($l9, $l3)) + (ord($__astroPHP_M[$t80]))) & 0xFFFFFFFF;
$l9 = $l7;
$l7 = $l7;
$t81 = $l6;
if ($t81) { continue 1; }
break;
}
} while (false);
$l6 = $l7;
$t82 = $l4 + 12; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l7 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = ($l7 === 0);
if ($t83) { break 2; }
$t84 = $l4 + 8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l5 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l4 + 16; $t86 = $l5; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$l10 = ($l5 + 4) & 0xFFFFFFFF;
$t87 = $l4 + 20; $t88 = $l10; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$l8 = $l2;
$l9 = $l12;
$t89 = C1849::f1849(($l4 + 16) & 0xFFFFFFFF);
$t90 = ($t89 === 0);
if ($t90) { continue 4; }
$t91 = $l5; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l1 = ($l6 + (unpack('V', $__astroPHP_M, $t91)[1])) & 0xFFFFFFFF;
$t92 = $l5; $t93 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$l8 = $l2;
$l9 = $l12;
$t94 = ($l1 >= $l6);
if ($t94) { continue 4; }
$l8 = $l2;
$l9 = $l12;
$t95 = ($l7 === 1);
if ($t95) { continue 4; }
$l8 = ((($l7 << (2 & 31)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF;
$l5 = $l10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$t96 = $l5; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l9 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = $l5; $t98 = ($l9 + 1) & 0xFFFFFFFF; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$l6 = $l8;
$l8 = ($l6 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t99 = ($l9 !== 4294967295);
if ($t99) { break 4; }
$l8 = $l8;
$l5 = $l5;
$t100 = $l6;
if ($t100) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t101 = $l4 + 12; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l4 + 24; $t103 = unpack('V', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l4 + 4; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$t105 = $l4 + 16; $t106 = unpack('P', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
C984::f984(($l4 + 16) & 0xFFFFFFFF);
$t107 = $l4 + 24; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = $l0 + 8; $t109 = unpack('V', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l4 + 16; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$t111 = $l0; $t112 = unpack('P', $__astroPHP_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1871::f1871(1105408, 19, 1106348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l2;
$l9 = $l12;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1910::f1910(1106028);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1106044);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l10, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
