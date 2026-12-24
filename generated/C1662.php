<?php
namespace AstroPHP\Internal\Generated;
final class C1662 {
public static function f1662($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$l11 = 0;
$l5 = 1;
do {
do {
$t1 = $l1 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l6 >= $l7);
if ($t3) { break 1; }
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = ((((($l6 << (4 & 31)) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$l12 = 0;
$l8 = $l6;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l8;
$l13 = $l11;
$l11 = $l12;
$l5 = $l5;
$t5 = (($l5 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = (((($l8 ^ 55296) + 4294965248) & 0xFFFFFFFF) > 1112063);
if ($t6) { break 3; }
$l8 = ($l8 + 4294967248) & 0xFFFFFFFF;
$t7 = ($l8 > 9);
if ($t7) { break 3; }
C1942::f1942($l3, $l11, 0, 10, 0);
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l10 = (int)(((unpack('P', $__astroPHP_M, $t8)[1]) !== 0));
$t9 = $l10;
if ($t9) { break 2; }
$t10 = $l3; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l11 = ($l10) ? $l13 : (unpack('P', $__astroPHP_M, $t10)[1]);
$l13 = __add64($l11, $l8);
$t11 = __ltu64($l13, $l11);
if ($t11) { break 2; }
$t12 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 24; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t15 = $l1 + 20; $t16 = $l9; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l12 = $l13;
$l11 = $l11;
$l8 = $l9;
$t17 = ($l7 !== $l9);
if ($t17) { continue 1; }
break;
}
$l11 = $l13;
$l5 = $l7;
break 3;
} while (false);
$l11 = 0;
$t18 = $l1 + 56; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 24; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = C1663::f1663(($l5 + $l4) & 0xFFFFFFFF, ($l5 + (unpack('V', $__astroPHP_M, $t19)[1])) & 0xFFFFFFFF, 1117058, 7);
$l5 = $t20;
$l8 = 2;
$l10 = 1;
break 4;
} while (false);
$l11 = $l11;
$l5 = $l9;
} while (false);
$l11 = $l11;
$l5 = (int)(($l5 === $l6));
} while (false);
$l12 = $l11;
do {
$t21 = ($l5 === 0);
if ($t21) { break 1; }
$t22 = $l1 + 24; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((unpack('V', $__astroPHP_M, $t22)[1]) !== $l4);
if ($t23) { break 1; }
$l11 = 0;
$l8 = 0;
$l10 = 1;
break 2;
} while (false);
$l11 = $l12 & -4294967296;
$l5 = ($l12 & 0xFFFFFFFF);
$l8 = 0;
$l10 = 0;
} while (false);
$l9 = $l5;
$l11 = $l11;
$l5 = $l8;
do {
$t24 = $l10;
if ($t24) { break 1; }
$l5 = 1;
$t25 = (($l11 | $l9) !== 0);
if ($t25) { break 1; }
$t26 = $l1 + 24; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 20; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l5 = 0;
} while (false);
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
$t30 = $l5;
if ($t30 === 0) { break 2; } elseif ($t30 === 1) { break 1; } elseif ($t30 === 2) { break 8; } else { break 1; }
} while (false);
$t31 = $l1 + 44; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 48; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ord($__astroPHP_M[$t32]);
if ($t33) { break 3; }
$t34 = ($l5 >= $l9);
if ($t34) { break 2; }
$t35 = $l1 + 24; $t36 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1 + 20; $t38 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} while (false);
C1658::f1658(($l3 + 36) & 0xFFFFFFFF, $l1, $l2);
$t39 = $l3 + 44; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$t40 = ((ord($__astroPHP_M[$t39])) === 255);
if ($t40) { break 5; }
$t41 = $l1 + 52; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l8 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l8 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l1 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l9 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l9 >= 12);
if ($t44) { break 3; }
$l5 = 0;
break 4;
} while (false);
$t45 = $l1 + 24; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l10 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l1 + 56; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l8 = unpack('V', $__astroPHP_M, $t46)[1];
do {
do {
$t47 = $l1 + 52; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l6 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l6 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l1 + 16; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l7 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l7 >= 12);
if ($t50) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l7 = (($l7 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t51 = $l1; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l7 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
$t53 = $l1 + 16; $t54 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$l5 = $l7;
} while (false);
$l1 = $l5;
$l5 = $l1;
do {
$t55 = $l1;
if ($t55) { break 1; }
$t56 = C1786::f1786($l6, 4, 12);
$l5 = $t56;
} while (false);
$l5 = $l5;
$t57 = ($l5 === 0);
if ($t57) { break 7; }
$t58 = $l5 + 8; $t59 = $l9; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l5 + 4; $t61 = ($l8 + $l10) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l5; $t63 = ($l8 + $l2) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 4; $t65 = $l5; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l0; $t67 = 10; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
break 10;
} while (false);
$t68 = $l1 + 56; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l8 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l1 + 24; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l10 = ($l8 + (unpack('V', $__astroPHP_M, $t69)[1])) & 0xFFFFFFFF;
$l8 = ($l8 + $l2) & 0xFFFFFFFF;
do {
$t70 = ($l5 < $l9);
if ($t70) { break 1; }
do {
do {
$t71 = $l1 + 52; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l6 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l6 + 8; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l1 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l1 + 16; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l7 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l7 >= 12);
if ($t74) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l7 = (($l7 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t75 = $l1; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ($l7 < (unpack('V', $__astroPHP_M, $t75)[1]));
if ($t76) { break 1; }
$t77 = $l1 + 16; $t78 = $l7; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$l5 = $l7;
} while (false);
$l1 = $l5;
$l5 = $l1;
do {
$t79 = $l1;
if ($t79) { break 1; }
$t80 = C1786::f1786($l6, 4, 12);
$l5 = $t80;
} while (false);
$l5 = $l5;
$t81 = ($l5 === 0);
if ($t81) { break 7; }
$t82 = $l5 + 8; $t83 = $l9; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l5 + 4; $t85 = $l10; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l5; $t87 = $l8; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l0 + 4; $t89 = $l5; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0; $t91 = 10; if ($t90 < 0 || $t90 + 1 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255);
break 10;
} while (false);
$t92 = C1664::f1664($l8, $l10, $l5);
$l5 = $t92;
$t93 = $l0; $t94 = 254; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255);
$t95 = $l0 + 4; $t96 = $l5; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
break 9;
} while (false);
$l5 = 0;
$l9 = (($l9 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t97 = $l1; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ($l9 < (unpack('V', $__astroPHP_M, $t97)[1]));
if ($t98) { break 1; }
$t99 = $l1 + 16; $t100 = $l9; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$l5 = $l9;
} while (false);
$l1 = $l5;
$l5 = $l1;
do {
$t101 = $l1;
if ($t101) { break 1; }
$t102 = C1786::f1786($l8, 4, 12);
$l5 = $t102;
} while (false);
$l5 = $l5;
$t103 = ($l5 === 0);
if ($t103) { break 4; }
$t104 = $l3 + 36; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$l11 = unpack('P', $__astroPHP_M, $t104)[1];
$t105 = $l3 + 44; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = $l5 + 8; $t107 = unpack('V', $__astroPHP_M, $t105)[1]; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l5; $t109 = $l11; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
__st64($__astroPHP_M, $t108, $t109);
$t110 = $l0 + 4; $t111 = $l5; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l0; $t113 = 5; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255);
break 7;
} while (false);
C1659::f1659(($l3 + 80) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t114 = $l3 + 105; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$l5 = ord($__astroPHP_M[$t114]);
$t115 = ($l5 !== 255);
if ($t115) { break 1; }
$l5 = 255;
break 2;
} while (false);
$t116 = $l3 + 97; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$t117 = $l3 + 61; $t118 = unpack('P', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l3 + 92; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
$t120 = $l3 + 56; $t121 = unpack('P', $__astroPHP_M, $t119)[1]; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l3 + 84; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
$t123 = $l3 + 48; $t124 = unpack('P', $__astroPHP_M, $t122)[1]; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
__st64($__astroPHP_M, $t123, $t124);
$l5 = $l5;
$t125 = $l3 + 106; if ($t125 < 0 || $t125 + 2 > $__astroPHP_N) __oob($t125);
$l9 = (ord($__astroPHP_M[$t125]) | (ord($__astroPHP_M[$t125 + 1]) << 8));
} while (false);
$l8 = $l9;
do {
$l9 = $l5;
$t126 = ($l9 === 2);
if ($t126) { break 1; }
$t127 = $l3 + 80; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l10 = unpack('V', $__astroPHP_M, $t127)[1];
do {
$t128 = ($l9 !== 255);
if ($t128) { break 1; }
$t129 = $l0; $t130 = 254; if ($t129 < 0 || $t129 + 1 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255);
$t131 = $l0 + 4; $t132 = $l10; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
break 8;
} while (false);
do {
do {
$t133 = $l1 + 52; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l6 = unpack('V', $__astroPHP_M, $t133)[1];
$t134 = $l6 + 8; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l1 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l1 + 16; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l7 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = ($l7 >= 28);
if ($t136) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l7 = (($l7 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t137 = $l1; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$t138 = ($l7 < (unpack('V', $__astroPHP_M, $t137)[1]));
if ($t138) { break 1; }
$t139 = $l1 + 16; $t140 = $l7; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$l5 = $l7;
} while (false);
$l1 = $l5;
$l5 = $l1;
do {
$t141 = $l1;
if ($t141) { break 1; }
$t142 = C1786::f1786($l6, 4, 28);
$l5 = $t142;
} while (false);
$l5 = $l5;
$t143 = ($l5 === 0);
if ($t143) { break 4; }
$t144 = $l3 + 61; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
$t145 = $l3 + 93; $t146 = unpack('P', $__astroPHP_M, $t144)[1]; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
__st64($__astroPHP_M, $t145, $t146);
$t147 = $l3 + 56; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
$t148 = $l3 + 88; $t149 = unpack('P', $__astroPHP_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l3 + 48; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
$t151 = $l3 + 80; $t152 = unpack('P', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
__st64($__astroPHP_M, $t151, $t152);
$t153 = $l5; $t154 = $l10; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l5 + 26; $t156 = $l8; if ($t155 < 0 || $t155 + 2 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255);
$t157 = $l5 + 25; $t158 = $l9; if ($t157 < 0 || $t157 + 1 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255);
$t159 = $l3 + 80; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$t160 = $l5 + 4; $t161 = unpack('P', $__astroPHP_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
$t162 = $l3 + 88; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
$t163 = $l5 + 12; $t164 = unpack('P', $__astroPHP_M, $t162)[1]; if ($t163 < 0 || $t163 + 8 > $__astroPHP_N) __oob($t163);
__st64($__astroPHP_M, $t163, $t164);
$t165 = $l3 + 93; if ($t165 < 0 || $t165 + 8 > $__astroPHP_N) __oob($t165);
$t166 = $l5 + 17; $t167 = unpack('P', $__astroPHP_M, $t165)[1]; if ($t166 < 0 || $t166 + 8 > $__astroPHP_N) __oob($t166);
__st64($__astroPHP_M, $t166, $t167);
$t168 = $l0 + 4; $t169 = $l5; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l0; $t171 = 6; if ($t170 < 0 || $t170 + 1 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255);
break 7;
} while (false);
C1660::f1660(($l3 + 80) & 0xFFFFFFFF, $l1, $l2);
$l5 = 254;
do {
$t172 = $l3 + 92; if ($t172 < 0 || $t172 + 1 > $__astroPHP_N) __oob($t172);
$l9 = ord($__astroPHP_M[$t172]);
$t173 = ($l9 === 254);
if ($t173) { break 1; }
$t174 = $l3 + 93; if ($t174 < 0 || $t174 + 2 > $__astroPHP_N) __oob($t174);
$t175 = $l3 + 76; $t176 = (ord($__astroPHP_M[$t174]) | (ord($__astroPHP_M[$t174 + 1]) << 8)); if ($t175 < 0 || $t175 + 2 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255); $__astroPHP_M[$t175 + 1] = chr(($t176 >> 8) & 255);
$t177 = $l3 + 95; if ($t177 < 0 || $t177 + 1 > $__astroPHP_N) __oob($t177);
$t178 = $l3 + 78; $t179 = ord($__astroPHP_M[$t177]); if ($t178 < 0 || $t178 + 1 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255);
$t180 = $l3 + 84; if ($t180 < 0 || $t180 + 8 > $__astroPHP_N) __oob($t180);
$l11 = unpack('P', $__astroPHP_M, $t180)[1];
$l5 = $l9;
} while (false);
$l11 = $l11;
$t181 = $l3 + 80; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l9 = unpack('V', $__astroPHP_M, $t181)[1];
do {
do {
do {
$l8 = $l5;
$t182 = ($l8 + 4294967042) & 0xFFFFFFFF;
if ($t182 === 0) { break 1; } elseif ($t182 === 1) { break 3; } else { break 2; }
} while (false);
$t183 = $l0; $t184 = 254; if ($t183 < 0 || $t183 + 1 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255);
$t185 = $l0 + 4; $t186 = $l9; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
break 8;
} while (false);
do {
do {
$t187 = $l1 + 52; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l7 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = $l7 + 8; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l1 = unpack('V', $__astroPHP_M, $t188)[1];
$t189 = $l1 + 16; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$l10 = unpack('V', $__astroPHP_M, $t189)[1];
$t190 = ($l10 >= 16);
if ($t190) { break 1; }
$l5 = 0;
break 2;
} while (false);
$l5 = 0;
$l10 = (($l10 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t191 = $l1; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$t192 = ($l10 < (unpack('V', $__astroPHP_M, $t191)[1]));
if ($t192) { break 1; }
$t193 = $l1 + 16; $t194 = $l10; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$l5 = $l10;
} while (false);
$l1 = $l5;
$l5 = $l1;
do {
$t195 = $l1;
if ($t195) { break 1; }
$t196 = C1786::f1786($l7, 4, 16);
$l5 = $t196;
} while (false);
$l5 = $l5;
$t197 = ($l5 === 0);
if ($t197) { break 4; }
$t198 = $l5 + 12; $t199 = $l8; if ($t198 < 0 || $t198 + 1 > $__astroPHP_N) __oob($t198);
$__astroPHP_M[$t198] = chr($t199 & 255);
$t200 = $l5 + 4; $t201 = $l11; if ($t200 < 0 || $t200 + 8 > $__astroPHP_N) __oob($t200);
__st64($__astroPHP_M, $t200, $t201);
$t202 = $l5; $t203 = $l9; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l3 + 76; if ($t204 < 0 || $t204 + 2 > $__astroPHP_N) __oob($t204);
$t205 = $l5 + 13; $t206 = (ord($__astroPHP_M[$t204]) | (ord($__astroPHP_M[$t204 + 1]) << 8)); if ($t205 < 0 || $t205 + 2 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255);
$t207 = $l3 + 78; if ($t207 < 0 || $t207 + 1 > $__astroPHP_N) __oob($t207);
$t208 = $l5 + 15; $t209 = ord($__astroPHP_M[$t207]); if ($t208 < 0 || $t208 + 1 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255);
$t210 = $l0 + 4; $t211 = $l5; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$__astroPHP_M[$t210] = chr($t211 & 255); $__astroPHP_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroPHP_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroPHP_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = $l0; $t213 = 3; if ($t212 < 0 || $t212 + 1 > $__astroPHP_N) __oob($t212);
$__astroPHP_M[$t212] = chr($t213 & 255);
break 7;
} while (false);
$t214 = $l1 + 50; if ($t214 < 0 || $t214 + 1 > $__astroPHP_N) __oob($t214);
$t215 = ((ord($__astroPHP_M[$t214])) === 0);
if ($t215) { break 5; }
$t216 = $l1 + 20; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$l5 = unpack('V', $__astroPHP_M, $t216)[1];
$t217 = $l1 + 8; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$t218 = ($l5 >= (unpack('V', $__astroPHP_M, $t217)[1]));
if ($t218) { break 5; }
$t219 = $l1 + 4; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$l9 = ((unpack('V', $__astroPHP_M, $t219)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t220 = $l9 + 8; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$t221 = ((unpack('V', $__astroPHP_M, $t220)[1]) !== 107);
if ($t221) { break 5; }
$t222 = $l9 + 4; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$t223 = $l1 + 24; $t224 = unpack('V', $__astroPHP_M, $t222)[1]; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$__astroPHP_M[$t223] = chr($t224 & 255); $__astroPHP_M[$t223 + 1] = chr(($t224 >> 8) & 255); $__astroPHP_M[$t223 + 2] = chr(($t224 >> 16) & 255); $__astroPHP_M[$t223 + 3] = chr(($t224 >> 24) & 255);
$t225 = $l1 + 20; $t226 = ($l5 + 1) & 0xFFFFFFFF; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
C1665::f1665(($l3 + 80) & 0xFFFFFFFF, $l1);
$t227 = $l3 + 84; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$l5 = unpack('V', $__astroPHP_M, $t227)[1];
$t228 = $l3 + 80; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$t229 = ((unpack('V', $__astroPHP_M, $t228)[1]) === 0);
if ($t229) { break 2; }
$t230 = $l0; $t231 = 254; if ($t230 < 0 || $t230 + 1 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255);
$t232 = $l0 + 4; $t233 = $l5; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
break 6;
} while (false);
$t234 = $l0; $t235 = 254; if ($t234 < 0 || $t234 + 1 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255);
$t236 = $l0 + 4; $t237 = $l9; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255); $__astroPHP_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroPHP_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroPHP_M[$t236 + 3] = chr(($t237 >> 24) & 255);
break 5;
} while (false);
$t238 = ($l5 === 0);
if ($t238) { break 2; }
do {
$t239 = $l3 + 88; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$l8 = unpack('V', $__astroPHP_M, $t239)[1];
$t240 = C1627::f1627(($l1 + 28) & 0xFFFFFFFF, $l5, $l8);
$t241 = $t240;
if ($t241) { break 1; }
$t242 = $l1 + 28; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$l5 = unpack('V', $__astroPHP_M, $t242)[1];
$t243 = $l5; if ($t243 < 0 || $t243 + 8 > $__astroPHP_N) __oob($t243);
$l11 = unpack('P', $__astroPHP_M, $t243)[1];
$t244 = $l1 + 32; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$l9 = unpack('V', $__astroPHP_M, $t244)[1];
$t245 = $l1 + 40; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$t246 = $l3 + 104; $t247 = unpack('V', $__astroPHP_M, $t245)[1]; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$__astroPHP_M[$t246] = chr($t247 & 255); $__astroPHP_M[$t246 + 1] = chr(($t247 >> 8) & 255); $__astroPHP_M[$t246 + 2] = chr(($t247 >> 16) & 255); $__astroPHP_M[$t246 + 3] = chr(($t247 >> 24) & 255);
$t248 = $l3 + 96; $t249 = $l5; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$__astroPHP_M[$t248] = chr($t249 & 255); $__astroPHP_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroPHP_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroPHP_M[$t248 + 3] = chr(($t249 >> 24) & 255);
$t250 = $l3 + 92; $t251 = ((($l5 + $l9) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$__astroPHP_M[$t250] = chr($t251 & 255); $__astroPHP_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroPHP_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroPHP_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l3 + 88; $t253 = ($l5 + 8) & 0xFFFFFFFF; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$__astroPHP_M[$t252] = chr($t253 & 255); $__astroPHP_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroPHP_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroPHP_M[$t252 + 3] = chr(($t253 >> 24) & 255);
$t254 = $l3 + 80; $t255 = ($l11 ^ -1) & -9187201950435737472; if ($t254 < 0 || $t254 + 8 > $__astroPHP_N) __oob($t254);
__st64($__astroPHP_M, $t254, $t255);
C1666::f1666(($l3 + 24) & 0xFFFFFFFF, ($l3 + 80) & 0xFFFFFFFF);
$t256 = $l1 + 56; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$l5 = unpack('V', $__astroPHP_M, $t256)[1];
$t257 = $l1 + 24; if ($t257 < 0 || $t257 + 4 > $__astroPHP_N) __oob($t257);
$t258 = $l3 + 28; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$t259 = $l3 + 32; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$t260 = C1667::f1667(($l5 + $l2) & 0xFFFFFFFF, ($l5 + (unpack('V', $__astroPHP_M, $t257)[1])) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t258)[1], unpack('V', $__astroPHP_M, $t259)[1]);
$l5 = $t260;
$t261 = $l0; $t262 = 254; if ($t261 < 0 || $t261 + 1 > $__astroPHP_N) __oob($t261);
$__astroPHP_M[$t261] = chr($t262 & 255);
$t263 = $l0 + 4; $t264 = $l5; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$__astroPHP_M[$t263] = chr($t264 & 255); $__astroPHP_M[$t263 + 1] = chr(($t264 >> 8) & 255); $__astroPHP_M[$t263 + 2] = chr(($t264 >> 16) & 255); $__astroPHP_M[$t263 + 3] = chr(($t264 >> 24) & 255);
C112::f112(($l3 + 24) & 0xFFFFFFFF, 4, 8);
break 5;
} while (false);
$t265 = $l1 + 24; if ($t265 < 0 || $t265 + 4 > $__astroPHP_N) __oob($t265);
$l7 = unpack('V', $__astroPHP_M, $t265)[1];
$t266 = $l1 + 56; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$l9 = unpack('V', $__astroPHP_M, $t266)[1];
do {
do {
$t267 = $l1 + 52; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$l4 = unpack('V', $__astroPHP_M, $t267)[1];
$t268 = $l4 + 8; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$l10 = unpack('V', $__astroPHP_M, $t268)[1];
$t269 = $l10 + 16; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$l6 = unpack('V', $__astroPHP_M, $t269)[1];
$t270 = ($l6 >= 16);
if ($t270) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l6 = (($l6 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t271 = $l10; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$t272 = ($l6 < (unpack('V', $__astroPHP_M, $t271)[1]));
if ($t272) { break 1; }
$t273 = $l10 + 16; $t274 = $l6; if ($t273 < 0 || $t273 + 4 > $__astroPHP_N) __oob($t273);
$__astroPHP_M[$t273] = chr($t274 & 255); $__astroPHP_M[$t273 + 1] = chr(($t274 >> 8) & 255); $__astroPHP_M[$t273 + 2] = chr(($t274 >> 16) & 255); $__astroPHP_M[$t273 + 3] = chr(($t274 >> 24) & 255);
$l1 = $l6;
} while (false);
$l10 = $l1;
$l1 = $l10;
do {
$t275 = $l10;
if ($t275) { break 1; }
$t276 = C1786::f1786($l4, 4, 16);
$l1 = $t276;
} while (false);
$l1 = $l1;
$t277 = ($l1 === 0);
if ($t277) { break 1; }
$t278 = $l1 + 12; $t279 = $l8; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$__astroPHP_M[$t278] = chr($t279 & 255); $__astroPHP_M[$t278 + 1] = chr(($t279 >> 8) & 255); $__astroPHP_M[$t278 + 2] = chr(($t279 >> 16) & 255); $__astroPHP_M[$t278 + 3] = chr(($t279 >> 24) & 255);
$t280 = $l1 + 8; $t281 = $l5; if ($t280 < 0 || $t280 + 4 > $__astroPHP_N) __oob($t280);
$__astroPHP_M[$t280] = chr($t281 & 255); $__astroPHP_M[$t280 + 1] = chr(($t281 >> 8) & 255); $__astroPHP_M[$t280 + 2] = chr(($t281 >> 16) & 255); $__astroPHP_M[$t280 + 3] = chr(($t281 >> 24) & 255);
$t282 = $l1 + 4; $t283 = ($l9 + $l7) & 0xFFFFFFFF; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$__astroPHP_M[$t282] = chr($t283 & 255); $__astroPHP_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroPHP_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroPHP_M[$t282 + 3] = chr(($t283 >> 24) & 255);
$t284 = $l1; $t285 = ($l9 + $l2) & 0xFFFFFFFF; if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$__astroPHP_M[$t284] = chr($t285 & 255); $__astroPHP_M[$t284 + 1] = chr(($t285 >> 8) & 255); $__astroPHP_M[$t284 + 2] = chr(($t285 >> 16) & 255); $__astroPHP_M[$t284 + 3] = chr(($t285 >> 24) & 255);
$t286 = $l0 + 4; $t287 = $l1; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$__astroPHP_M[$t286] = chr($t287 & 255); $__astroPHP_M[$t286 + 1] = chr(($t287 >> 8) & 255); $__astroPHP_M[$t286 + 2] = chr(($t287 >> 16) & 255); $__astroPHP_M[$t286 + 3] = chr(($t287 >> 24) & 255);
$t288 = $l0; $t289 = 11; if ($t288 < 0 || $t288 + 1 > $__astroPHP_N) __oob($t288);
$__astroPHP_M[$t288] = chr($t289 & 255);
break 4;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t290 = $l1 + 56; if ($t290 < 0 || $t290 + 4 > $__astroPHP_N) __oob($t290);
$l5 = unpack('V', $__astroPHP_M, $t290)[1];
$t291 = $l1 + 24; if ($t291 < 0 || $t291 + 4 > $__astroPHP_N) __oob($t291);
$t292 = C1668::f1668(($l5 + $l2) & 0xFFFFFFFF, ($l5 + (unpack('V', $__astroPHP_M, $t291)[1])) & 0xFFFFFFFF);
$l5 = $t292;
$t293 = $l0; $t294 = 254; if ($t293 < 0 || $t293 + 1 > $__astroPHP_N) __oob($t293);
$__astroPHP_M[$t293] = chr($t294 & 255);
$t295 = $l0 + 4; $t296 = $l5; if ($t295 < 0 || $t295 + 4 > $__astroPHP_N) __oob($t295);
$__astroPHP_M[$t295] = chr($t296 & 255); $__astroPHP_M[$t295 + 1] = chr(($t296 >> 8) & 255); $__astroPHP_M[$t295 + 2] = chr(($t296 >> 16) & 255); $__astroPHP_M[$t295 + 3] = chr(($t296 >> 24) & 255);
break 2;
} while (false);
$t297 = $l0; $t298 = 255; if ($t297 < 0 || $t297 + 1 > $__astroPHP_N) __oob($t297);
$__astroPHP_M[$t297] = chr($t298 & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
