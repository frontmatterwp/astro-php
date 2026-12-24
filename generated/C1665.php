<?php
namespace AstroPHP\Internal\Generated;
final class C1665 {
public static function f1665($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 >= $l4);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = ((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l5 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 60);
if ($t5) { break 1; }
$t6 = $l1 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 24; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t10 = $l1 + 20; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
do {
do {
do {
do {
do {
$t12 = ($l5 >= $l4);
if ($t12) { break 1; }
do {
$t13 = $l1 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l8 = ((unpack('V', $__astroPHP_M, $t13)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t14 = $l8 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l9 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = (((($l9 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t15) { break 1; }
do {
do {
$t16 = ($l9 < 128);
if ($t16) { break 1; }
$t17 = ((($l9 > 261631)) ? 1059993 : ((($l9 >> (9 & 31)) + 1128768) & 0xFFFFFFFF)); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (((((ord($__astroPHP_M[$t17])) << (5 & 31)) & 0xFFFFFFFF) + (($l9 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l10 = (ord($__astroPHP_M[$t18])) >> (($l9 & 7) & 31);
break 2;
} while (false);
$t19 = $l9 + 1129280; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l10 = ord($__astroPHP_M[$t19]);
} while (false);
do {
$t20 = $l10 & 1;
if ($t20) { break 1; }
$t21 = ($l9 === 95);
if ($t21) { break 1; }
$t22 = ($l9 !== 36);
if ($t22) { break 2; }
} while (false);
$t23 = $l8 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l1 + 24; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 20; $t27 = ($l3 + 2) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l4 = $l9;
$l9 = 1;
break 9;
} while (false);
$t28 = ($l9 !== 92);
if ($t28) { break 1; }
$t29 = $l8 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 24; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 20; $t33 = ($l3 + 2) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C1677::f1677(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t34 = $l2 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$l4 = $l3;
$t35 = $l2 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l5 = unpack('V', $__astroPHP_M, $t35)[1];
$l8 = $l5;
$l9 = $l8;
$t36 = $l5;
if ($t36 === 0) { break 3; } elseif ($t36 === 1) { break 2; } elseif ($t36 === 2) { break 8; } else { break 2; }
} while (false);
$t37 = $l1 + 48; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ord($__astroPHP_M[$t37]);
if ($t38) { break 6; }
do {
$l8 = (int)(($l5 >= $l4));
$t39 = $l8;
if ($t39) { break 1; }
$t40 = $l1 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = (((unpack('V', $__astroPHP_M, $t40)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l9 = unpack('V', $__astroPHP_M, $t41)[1];
} while (false);
$l5 = $l9;
$t42 = $l8;
if ($t42) { break 6; }
$t43 = (($l5 & 4294966272) !== 55296);
if ($t43) { break 6; }
do {
$l10 = ($l3 + 2) & 0xFFFFFFFF;
$l4 = (int)(($l10 >= $l4));
$t44 = $l4;
if ($t44) { break 1; }
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (((unpack('V', $__astroPHP_M, $t45)[1]) + (($l10 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l9 = unpack('V', $__astroPHP_M, $t46)[1];
} while (false);
$l8 = $l9;
$t47 = $l4;
if ($t47) { break 6; }
$l9 = 0;
$t48 = (($l8 & 4294966272) !== 56320);
if ($t48) { break 7; }
$t49 = $l1 + 20; $t50 = ($l3 + 3) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = (((unpack('V', $__astroPHP_M, $t51)[1]) + (($l10 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l10 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l1 + 24; $t54 = $l10; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
do {
$l3 = ((((($l5 << (10 & 31)) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
$t55 = (((($l3 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t55) { break 1; }
do {
do {
$t56 = ($l3 < 128);
if ($t56) { break 1; }
$t57 = ((($l3 > 261631)) ? 1059993 : ((($l3 >> (9 & 31)) + 1128768) & 0xFFFFFFFF)); if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$t58 = (((((ord($__astroPHP_M[$t57])) << (5 & 31)) & 0xFFFFFFFF) + (($l8 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$l5 = (ord($__astroPHP_M[$t58])) >> (($l8 & 7) & 31);
break 2;
} while (false);
$t59 = $l3 + 1129280; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$l5 = ord($__astroPHP_M[$t59]);
} while (false);
$l4 = $l3;
$l9 = 1;
$t60 = $l5 & 1;
if ($t60) { break 8; }
} while (false);
$t61 = $l1 + 56; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l3 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = C1678::f1678(($l3 + $l7) & 0xFFFFFFFF, ($l3 + $l10) & 0xFFFFFFFF);
$l4 = $t62;
$l9 = 2;
break 7;
} while (false);
$t63 = (((($l3 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t63) { break 3; }
$l5 = $l3;
do {
do {
$t64 = ($l3 < 128);
if ($t64) { break 1; }
$t65 = ((($l3 > 261631)) ? 1059993 : ((($l3 >> (9 & 31)) + 1128768) & 0xFFFFFFFF)); if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$t66 = (((((ord($__astroPHP_M[$t65])) << (5 & 31)) & 0xFFFFFFFF) + (($l3 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$l4 = (ord($__astroPHP_M[$t66])) >> (($l3 & 7) & 31);
break 2;
} while (false);
$t67 = $l5 + 1129280; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$l4 = ord($__astroPHP_M[$t67]);
} while (false);
$l9 = $l3;
do {
$t68 = (($l4 & 1) === 0);
if ($t68) { break 1; }
$l4 = $l9;
$l9 = $l8;
break 7;
} while (false);
$l4 = $l3;
$t69 = ($l3 !== 36);
if ($t69) { break 2; }
$l4 = $l4;
$l9 = $l8;
break 6;
} while (false);
$t70 = $l1 + 56; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l3 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l1 + 24; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = C1679::f1679(($l3 + $l7) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t71)[1])) & 0xFFFFFFFF);
$l4 = $t72;
$l9 = 2;
break 5;
} while (false);
$l4 = $l4;
$l9 = $l8;
$t73 = ($l5 === 95);
if ($t73) { break 4; }
} while (false);
$t74 = $l1 + 56; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l3 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l1 + 24; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = C1679::f1679(($l3 + $l7) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t75)[1])) & 0xFFFFFFFF);
$l4 = $t76;
$l9 = 2;
break 3;
} while (false);
$t77 = $l0 + 4; $t78 = 0; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$l1 = 0;
break 3;
} while (false);
$l9 = 0;
} while (false);
$l8 = $l4;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t79 = $l9;
if ($t79 === 0) { break 3; } elseif ($t79 === 1) { break 2; } elseif ($t79 === 2) { break 1; } else { break 2; }
} while (false);
$l3 = $l8;
$l4 = 1;
break 2;
} while (false);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l3;
do {
do {
$t80 = $l1 + 20; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l3 = unpack('V', $__astroPHP_M, $t80)[1];
$t81 = $l1 + 8; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l8 = unpack('V', $__astroPHP_M, $t81)[1];
$l4 = (int)(($l3 >= $l8));
$t82 = $l4;
if ($t82) { break 1; }
$t83 = $l1 + 4; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l10 = ((unpack('V', $__astroPHP_M, $t83)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t84 = $l10 + 8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l5 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t85) { break 1; }
do {
do {
$t86 = ($l5 < 128);
if ($t86) { break 1; }
$t87 = ((($l5 > 918015)) ? 1059993 : ((($l5 >> (9 & 31)) + 1129408) & 0xFFFFFFFF)); if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$t88 = (((((ord($__astroPHP_M[$t87])) << (5 & 31)) & 0xFFFFFFFF) + (($l5 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$l11 = (ord($__astroPHP_M[$t88])) >> (($l5 & 7) & 31);
break 2;
} while (false);
$t89 = $l5 + 1131264; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$l11 = ord($__astroPHP_M[$t89]);
} while (false);
$l11 = $l11;
do {
$t90 = ($l5 === 36);
if ($t90) { break 1; }
$t91 = (($l11 & 1) === 0);
if ($t91) { break 2; }
} while (false);
$t92 = $l10 + 4; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = $l1 + 24; $t94 = unpack('V', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l1 + 20; $t96 = ($l3 + 1) & 0xFFFFFFFF; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$l4 = 1;
$l5 = $l5;
break 2;
} while (false);
$t97 = $l1 + 24; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l10 = unpack('V', $__astroPHP_M, $t97)[1];
do {
do {
do {
do {
do {
do {
$t98 = $l4;
if ($t98) { break 1; }
$t99 = $l1 + 4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l5 = ((unpack('V', $__astroPHP_M, $t99)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t100 = $l5 + 8; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = ((unpack('V', $__astroPHP_M, $t100)[1]) !== 92);
if ($t101) { break 1; }
$t102 = $l5 + 4; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l1 + 24; $t104 = unpack('V', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l1 + 20; $t106 = ($l3 + 1) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
C1677::f1677(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t107 = $l2 + 8; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l9 = unpack('V', $__astroPHP_M, $t107)[1];
$l8 = $l9;
$l4 = $l8;
$t108 = $l2 + 12; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l3 = unpack('V', $__astroPHP_M, $t108)[1];
$l5 = $l3;
$t109 = $l9;
if ($t109 === 0) { break 3; } elseif ($t109 === 1) { break 2; } elseif ($t109 === 2) { break 7; } else { break 2; }
} while (false);
$t110 = $l1 + 48; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$t111 = ord($__astroPHP_M[$t110]);
if ($t111) { break 5; }
do {
$t112 = $l4;
if ($t112) { break 1; }
$t113 = $l1 + 4; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = (((unpack('V', $__astroPHP_M, $t113)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l5 = unpack('V', $__astroPHP_M, $t114)[1];
} while (false);
$l11 = $l5;
$t115 = $l4;
if ($t115) { break 5; }
$t116 = (($l11 & 4294966272) !== 55296);
if ($t116) { break 5; }
do {
$l12 = ($l3 + 1) & 0xFFFFFFFF;
$l5 = (int)(($l12 >= $l8));
$t117 = $l5;
if ($t117) { break 1; }
$t118 = $l1 + 4; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = (((unpack('V', $__astroPHP_M, $t118)[1]) + (($l12 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l4 = unpack('V', $__astroPHP_M, $t119)[1];
} while (false);
$l8 = $l4;
$t120 = $l5;
if ($t120) { break 5; }
$l4 = 0;
$l5 = $l9;
$t121 = (($l8 & 4294966272) !== 56320);
if ($t121) { break 6; }
$t122 = $l1 + 20; $t123 = ($l3 + 2) & 0xFFFFFFFF; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l1 + 4; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = (((unpack('V', $__astroPHP_M, $t124)[1]) + (($l12 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l12 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = $l1 + 24; $t127 = $l12; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
do {
$l3 = ((((($l11 << (10 & 31)) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
$t128 = (((($l3 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t128) { break 1; }
do {
do {
$t129 = ($l3 < 128);
if ($t129) { break 1; }
$t130 = ((($l3 > 918015)) ? 1059993 : ((($l3 >> (9 & 31)) + 1129408) & 0xFFFFFFFF)); if ($t130 < 0 || $t130 + 1 > $__astroPHP_N) __oob($t130);
$t131 = (((((ord($__astroPHP_M[$t130])) << (5 & 31)) & 0xFFFFFFFF) + (($l8 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$l9 = (ord($__astroPHP_M[$t131])) >> (($l8 & 7) & 31);
break 2;
} while (false);
$t132 = $l3 + 1131264; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$l9 = ord($__astroPHP_M[$t132]);
} while (false);
$l4 = 1;
$l5 = $l3;
$t133 = $l9 & 1;
if ($t133) { break 7; }
} while (false);
$l4 = 2;
$t134 = $l1 + 56; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l3 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = C1678::f1678(($l3 + $l10) & 0xFFFFFFFF, ($l3 + $l12) & 0xFFFFFFFF);
$l5 = $t135;
break 6;
} while (false);
$t136 = (((($l3 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t136) { break 3; }
$l4 = $l3;
do {
do {
$t137 = ($l3 < 128);
if ($t137) { break 1; }
$t138 = ((($l3 > 918015)) ? 1059993 : ((($l3 >> (9 & 31)) + 1129408) & 0xFFFFFFFF)); if ($t138 < 0 || $t138 + 1 > $__astroPHP_N) __oob($t138);
$t139 = (((((ord($__astroPHP_M[$t138])) << (5 & 31)) & 0xFFFFFFFF) + (($l3 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t139 < 0 || $t139 + 1 > $__astroPHP_N) __oob($t139);
$l4 = (ord($__astroPHP_M[$t139])) >> (($l3 & 7) & 31);
break 2;
} while (false);
$t140 = $l4 + 1131264; if ($t140 < 0 || $t140 + 1 > $__astroPHP_N) __oob($t140);
$l4 = ord($__astroPHP_M[$t140]);
} while (false);
$l9 = $l4;
$l5 = $l3;
$t141 = ($l3 !== 36);
if ($t141) { break 2; }
$l4 = $l8;
$l5 = $l5;
break 5;
} while (false);
$l4 = 2;
$t142 = $l1 + 56; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l3 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = $l1 + 24; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = C1679::f1679(($l3 + $l10) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t143)[1])) & 0xFFFFFFFF);
$l5 = $t144;
break 4;
} while (false);
$l4 = $l8;
$l5 = $l5;
$t145 = $l9 & 1;
if ($t145) { break 3; }
} while (false);
$l4 = 2;
$t146 = $l1 + 56; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l3 = unpack('V', $__astroPHP_M, $t146)[1];
$t147 = $l1 + 24; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = C1679::f1679(($l3 + $l10) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t147)[1])) & 0xFFFFFFFF);
$l5 = $t148;
break 2;
} while (false);
$l4 = 0;
$l5 = $l9;
} while (false);
$l5 = $l5;
$l3 = $l5;
do {
$t149 = $l4;
if ($t149 === 0) { break 3; } elseif ($t149 === 1) { continue 2; } elseif ($t149 === 2) { break 1; } else { continue 2; }
} while (false);
break;
}
$l3 = $l5;
$l4 = 1;
break 2;
} while (false);
$t150 = $l1 + 16; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$l3 = unpack('V', $__astroPHP_M, $t150)[1];
$t151 = $l1 + 12; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$l4 = unpack('V', $__astroPHP_M, $t151)[1];
$t152 = $l1 + 24; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l5 = unpack('V', $__astroPHP_M, $t152)[1];
$t153 = ($l5 < $l7);
if ($t153) { break 3; }
$t154 = ($l5 > $l3);
if ($t154) { break 3; }
do {
$t155 = ($l7 === $l3);
if ($t155) { break 1; }
do {
$t156 = ($l7 === 0);
if ($t156) { break 1; }
$t157 = (($l4 + $l7) & 0xFFFFFFFF); if ($t157 < 0 || $t157 + 1 > $__astroPHP_N) __oob($t157);
$t158 = (__s32((__s8_32(ord($__astroPHP_M[$t157])))) <= __s32(4294967231));
if ($t158) { break 5; }
} while (false);
$t159 = ($l5 === $l3);
if ($t159) { break 1; }
$t160 = (($l4 + $l5) & 0xFFFFFFFF); if ($t160 < 0 || $t160 + 1 > $__astroPHP_N) __oob($t160);
$t161 = (__s32((__s8_32(ord($__astroPHP_M[$t160])))) <= __s32(4294967231));
if ($t161) { break 4; }
} while (false);
$l3 = ($l4 + $l7) & 0xFFFFFFFF;
$l4 = 0;
$l5 = ($l5 - $l7) & 0xFFFFFFFF;
} while (false);
$l5 = $l5;
$l3 = $l3;
do {
$t162 = ($l4 === 0);
if ($t162) { break 1; }
$t163 = $l0 + 4; $t164 = $l3; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$l1 = 1;
break 2;
} while (false);
do {
$t165 = ($l3 === 0);
if ($t165) { break 1; }
$t166 = $l1 + 20; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l4 = unpack('V', $__astroPHP_M, $t166)[1];
$t167 = $l1 + 8; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$t168 = ($l4 >= (unpack('V', $__astroPHP_M, $t167)[1]));
if ($t168) { break 1; }
$t169 = $l1 + 4; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l9 = ((unpack('V', $__astroPHP_M, $t169)[1]) + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t170 = $l9 + 8; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$t171 = ((unpack('V', $__astroPHP_M, $t170)[1]) !== 62);
if ($t171) { break 1; }
$t172 = $l0 + 8; $t173 = $l5; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l0 + 4; $t175 = $l3; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l9 + 4; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$t177 = $l1 + 24; $t178 = unpack('V', $__astroPHP_M, $t176)[1]; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255); $__astroPHP_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroPHP_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroPHP_M[$t177 + 3] = chr(($t178 >> 24) & 255);
$t179 = $l1 + 20; $t180 = ($l4 + 1) & 0xFFFFFFFF; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255); $__astroPHP_M[$t179 + 1] = chr(($t180 >> 8) & 255); $__astroPHP_M[$t179 + 2] = chr(($t180 >> 16) & 255); $__astroPHP_M[$t179 + 3] = chr(($t180 >> 24) & 255);
$l1 = 0;
break 2;
} while (false);
$t181 = $l1 + 56; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l3 = unpack('V', $__astroPHP_M, $t181)[1];
$t182 = $l1 + 24; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$t183 = C1656::f1656(($l3 + $l6) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t182)[1])) & 0xFFFFFFFF, 1116972, 20);
$t184 = $l0 + 4; $t185 = $t183; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$l1 = 1;
} while (false);
$t186 = $l0; $t187 = $l1; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
C1898::f1898($l4, $l3, $l7, $l5, 1117196);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
