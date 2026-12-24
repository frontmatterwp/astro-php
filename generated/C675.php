<?php
namespace AstroPHP\Internal\Generated;
final class C675 {
public static function f675($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t1) { break 1; }
$t2 = $l1 + 298; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (((ord($__astroPHP_M[$t2])) & 1) === 0);
if ($t3) { break 1; }
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l11 = unpack('P', $__astroPHP_M, $t4)[1];
C150::f150($l1, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t5 = $l1 + 292; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t8 = $l4 + 64; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l11 = unpack('P', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 72; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l12 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 296; $t11 = $l12; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 288; $t13 = $l11; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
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
$l5 = ($l12 & 0xFFFFFFFF);
$l6 = $l5 & 255;
$t14 = (__s32($l6) > __s32(102));
if ($t14) { break 1; }
do {
$t15 = ($l6 + 4294967283) & 0xFFFFFFFF;
if ($t15 === 0) { break 6; } elseif ($t15 === 1) { break 15; } elseif ($t15 === 2) { break 15; } elseif ($t15 === 3) { break 15; } elseif ($t15 === 4) { break 15; } elseif ($t15 === 5) { break 15; } elseif ($t15 === 6) { break 15; } elseif ($t15 === 7) { break 15; } elseif ($t15 === 8) { break 15; } elseif ($t15 === 9) { break 15; } elseif ($t15 === 10) { break 15; } elseif ($t15 === 11) { break 3; } else { break 1; }
} while (false);
$t16 = ($l6 === 50);
if ($t16) { break 7; }
$t17 = ($l6 !== 72);
if ($t17) { break 14; }
$t18 = $l1 + 552; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ((ord($__astroPHP_M[$t18])) === 0);
if ($t19) { break 14; }
$t20 = $l1 + 72; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l4 + 72; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l1 + 64; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l4 + 64; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l1 + 56; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l4 + 92; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 206; if ($t29 < 0 || $t29 + 2 > $__astroPHP_N) __oob($t29);
$t30 = $l4 + 100; $t31 = (ord($__astroPHP_M[$t29]) | (ord($__astroPHP_M[$t29 + 1]) << 8)); if ($t30 < 0 || $t30 + 2 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255);
$t32 = $l1 + 36; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l4 + 96; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 160; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l6 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l4 + 84; $t37 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 80; $t39 = ($l6) ? 2147483649 : 2147483648; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
C207::f207($l1, ($l4 + 64) & 0xFFFFFFFF);
$t40 = $l4 + 56; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l6 = ord($__astroPHP_M[$t40]);
$t41 = ($l6 === 109);
if ($t41) { break 8; }
$t42 = ($l6 === 143);
if ($t42) { break 9; }
$t43 = $l3 + 8; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l4 + 72; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l3; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l4 + 64; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = C676::f676($l1, $l2, ($l4 + 64) & 0xFFFFFFFF);
$l3 = $t49;
$l1 = 67;
break 15;
} while (false);
do {
$t50 = ($l6 + 4294967193) & 0xFFFFFFFF;
if ($t50 === 0) { break 10; } elseif ($t50 === 1) { break 14; } elseif ($t50 === 2) { break 14; } elseif ($t50 === 3) { break 14; } elseif ($t50 === 4) { break 14; } elseif ($t50 === 5) { break 14; } elseif ($t50 === 6) { break 3; } else { break 1; }
} while (false);
$t51 = ($l6 === 143);
if ($t51) { break 3; }
$t52 = ($l6 === 168);
if ($t52) { break 10; }
break 13;
} while (false);
$l3 = ($l11 & 0xFFFFFFFF);
do {
$t53 = (((($l5 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t53) { break 1; }
$t54 = $l1 + 298; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$t55 = (((ord($__astroPHP_M[$t54])) & 1) === 0);
if ($t55) { break 1; }
C150::f150($l1, $l3, ((__shru64($l11, 32)) & 0xFFFFFFFF));
} while (false);
$t56 = $l1 + 292; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l1 + 548; $t58 = unpack('V', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
C151::f151(($l4 + 64) & 0xFFFFFFFF, $l1);
$t59 = $l4 + 64; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l11 = unpack('P', $__astroPHP_M, $t59)[1];
$t60 = $l4 + 72; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l1 + 296; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l1 + 288; $t64 = $l11; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
C677::f677(($l4 + 16) & 0xFFFFFFFF, $l1, $l3, 0);
$t65 = $l4 + 20; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l5 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l4 + 68; $t67 = $l5; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l4 + 16; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$l6 = ord($__astroPHP_M[$t68]);
$t69 = $l4 + 64; $t70 = $l6; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$l3 = ($l6 + 4294967264) & 0xFFFFFFFF;
$t71 = (($l3 & 255) < 9);
if ($t71) { break 4; }
C1504::f1504(($l4 + 8) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF);
$t72 = $l4 + 8; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l4 + 12; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = C678::f678(unpack('V', $__astroPHP_M, $t72)[1], unpack('V', $__astroPHP_M, $t73)[1]);
C144::f144($l1, $t74);
$t75 = $l1 + 544; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
C1618::f1618($l4, unpack('V', $__astroPHP_M, $t75)[1]);
$t76 = $l4; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$l1 = ord($__astroPHP_M[$t76]);
$t77 = $l4 + 4; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l3 = unpack('V', $__astroPHP_M, $t77)[1];
break 14;
} while (false);
$t78 = C679::f679($l1, $l2);
$l3 = $t78;
$l1 = 67;
break 12;
} while (false);
$t79 = C680::f680($l1, $l2);
$l3 = $t79;
$l1 = 65;
break 11;
} while (false);
$t80 = $l3 + 8; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l4 + 72; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$t83 = $l3; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l4 + 64; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = C681::f681($l1, $l2, ($l4 + 64) & 0xFFFFFFFF);
$l3 = $t86;
$l1 = 66;
break 10;
} while (false);
$t87 = (($l3 & 255) >= 9);
if ($t87) { break 6; }
$t88 = $l1 + 548; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l7 = unpack('V', $__astroPHP_M, $t88)[1];
do {
do {
$t89 = $l1 + 544; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l8 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l8 + 8; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l9 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l9 + 16; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l10 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l10 >= 76);
if ($t92) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l10 = (($l10 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t93 = $l9; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = ($l10 < (unpack('V', $__astroPHP_M, $t93)[1]));
if ($t94) { break 1; }
$t95 = $l9 + 16; $t96 = $l10; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$l3 = $l10;
} while (false);
$l9 = $l3;
$l3 = $l9;
do {
$t97 = $l9;
if ($t97) { break 1; }
$t98 = C1786::f1786($l8, 4, 76);
$l3 = $t98;
} while (false);
$l3 = $l3;
$t99 = ($l3 === 0);
if ($t99) { break 7; }
$t100 = $l3 + 72; $t101 = 0; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$t102 = $l3 + 64; $t103 = -4294967296; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l3 + 60; $t105 = 2; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l3 + 28; $t107 = $l8; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l3 + 24; $t109 = 0; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l3 + 16; $t111 = 4; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$t112 = $l3 + 12; $t113 = $l5; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l3 + 8; $t115 = $l6; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255);
$t116 = $l3 + 4; $t117 = $l7; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l3; $t119 = $l2; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
do {
$t120 = $l1 + 553; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$t121 = (__s32((__s8_32(ord($__astroPHP_M[$t120])))) >= __s32(0));
if ($t121) { break 1; }
C445::f445(($l1 + 360) & 0xFFFFFFFF, $l3);
} while (false);
$l3 = $l3;
$l1 = 67;
break 9;
} while (false);
$t122 = $l1 + 552; if ($t122 < 0 || $t122 + 1 > $__astroPHP_N) __oob($t122);
$t123 = ((ord($__astroPHP_M[$t122])) === 0);
if ($t123) { break 7; }
$t124 = $l1 + 72; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
$t125 = $l4 + 72; $t126 = unpack('P', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
__st64($__astroPHP_M, $t125, $t126);
$t127 = $l1 + 64; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$t128 = $l4 + 64; $t129 = unpack('P', $__astroPHP_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
$t130 = $l1 + 56; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = $l4 + 92; $t132 = unpack('V', $__astroPHP_M, $t130)[1]; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
$t133 = $l1 + 206; if ($t133 < 0 || $t133 + 2 > $__astroPHP_N) __oob($t133);
$t134 = $l4 + 100; $t135 = (ord($__astroPHP_M[$t133]) | (ord($__astroPHP_M[$t133 + 1]) << 8)); if ($t134 < 0 || $t134 + 2 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255);
$t136 = $l1 + 36; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = $l4 + 96; $t138 = unpack('V', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l1 + 160; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l6 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = $l4 + 84; $t141 = $l6; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l4 + 80; $t143 = ($l6) ? 2147483649 : 2147483648; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
C151::f151(($l4 + 48) & 0xFFFFFFFF, $l1);
C207::f207($l1, ($l4 + 64) & 0xFFFFFFFF);
$t144 = $l4 + 56; if ($t144 < 0 || $t144 + 1 > $__astroPHP_N) __oob($t144);
$t145 = ((ord($__astroPHP_M[$t144])) !== 62);
if ($t145) { break 7; }
$t146 = C682::f682($l1, $l2);
$l3 = $t146;
$l1 = 69;
break 8;
} while (false);
$t147 = C679::f679($l1, $l2);
$l3 = $t147;
$l1 = 67;
break 7;
} while (false);
$t148 = C680::f680($l1, $l2);
$l3 = $t148;
$l1 = 65;
break 6;
} while (false);
$t149 = $l1 + 552; if ($t149 < 0 || $t149 + 1 > $__astroPHP_N) __oob($t149);
$t150 = ((ord($__astroPHP_M[$t149])) === 0);
if ($t150) { break 4; }
$t151 = C683::f683($l1, $l2);
$l3 = $t151;
$l1 = 68;
break 5;
} while (false);
C496::f496(($l4 + 32) & 0xFFFFFFFF, $l1);
do {
$t152 = C1565::f1565($l3);
$t153 = $t152;
if ($t153) { break 1; }
C1615::f1615(($l4 + 24) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF);
$t154 = $l4 + 28; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$l6 = unpack('V', $__astroPHP_M, $t154)[1];
$t155 = ($l6 === 0);
if ($t155) { break 1; }
$l7 = ($l1 + 320) & 0xFFFFFFFF;
$l6 = __mul32($l6, 20);
$t156 = $l4 + 24; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l5 = unpack('V', $__astroPHP_M, $t156)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l6;
$l5 = $l5;
$t157 = $l5; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = (($l5 + 4) & 0xFFFFFFFF); if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = C684::f684(unpack('V', $__astroPHP_M, $t157)[1], unpack('V', $__astroPHP_M, $t158)[1]);
$l9 = $t159;
do {
$t160 = $l1 + 328; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$l6 = unpack('V', $__astroPHP_M, $t160)[1];
$t161 = $l1 + 320; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$t162 = ($l6 !== (unpack('V', $__astroPHP_M, $t161)[1]));
if ($t162) { break 1; }
C201::f201($l7);
} while (false);
$t163 = $l1 + 324; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$t164 = (((unpack('V', $__astroPHP_M, $t163)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t165 = $l9; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l1 + 328; $t167 = ($l6 + 1) & 0xFFFFFFFF; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$l8 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l6 = $l8;
$l5 = ($l5 + 20) & 0xFFFFFFFF;
$t168 = $l8;
if ($t168) { continue 1; }
break;
}
} while (false);
$l7 = ($l11 & 0xFFFFFFFF);
$t169 = $l4 + 32; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l6 = unpack('V', $__astroPHP_M, $t169)[1];
$t170 = $l4 + 36; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$l9 = ($l6 + (__mul32((unpack('V', $__astroPHP_M, $t170)[1]), 20))) & 0xFFFFFFFF;
$t171 = $l4 + 52; $t172 = $l9; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
$t173 = $l4 + 48; $t174 = $l6; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255); $__astroPHP_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroPHP_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroPHP_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
do {
do {
$l6 = $l6;
$t175 = ($l6 !== $l9);
if ($t175) { break 1; }
$l8 = 255;
$l11 = $l11;
$l6 = $l6;
break 2;
} while (false);
$l5 = ($l6 + 20) & 0xFFFFFFFF;
$t176 = $l4 + 48; $t177 = $l5; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l6 + 8; if ($t178 < 0 || $t178 + 1 > $__astroPHP_N) __oob($t178);
$l8 = ord($__astroPHP_M[$t178]);
$t179 = $l6; if ($t179 < 0 || $t179 + 8 > $__astroPHP_N) __oob($t179);
$l11 = unpack('P', $__astroPHP_M, $t179)[1];
$t180 = $l6 + 16; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$t181 = $l4 + 71; $t182 = unpack('V', $__astroPHP_M, $t180)[1]; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255); $__astroPHP_M[$t181 + 1] = chr(($t182 >> 8) & 255); $__astroPHP_M[$t181 + 2] = chr(($t182 >> 16) & 255); $__astroPHP_M[$t181 + 3] = chr(($t182 >> 24) & 255);
$t183 = $l6 + 9; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
$t184 = $l4 + 64; $t185 = unpack('P', $__astroPHP_M, $t183)[1]; if ($t184 < 0 || $t184 + 8 > $__astroPHP_N) __oob($t184);
__st64($__astroPHP_M, $t184, $t185);
$l8 = $l8;
$l11 = $l11;
$l6 = $l5;
} while (false);
$l5 = $l6;
$l11 = $l11;
do {
$l8 = $l8;
$t186 = (($l8 & 255) === 255);
if ($t186) { break 1; }
do {
$t187 = $l3 + 4; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l6 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = $l3 + 8; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$t189 = ($l6 !== (unpack('V', $__astroPHP_M, $t188)[1]));
if ($t189) { break 1; }
C280::f280($l3, ($l4 + 48) & 0xFFFFFFFF);
} while (false);
$t190 = $l3 + 4; $t191 = ($l6 + 1) & 0xFFFFFFFF; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l3; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$l6 = ((unpack('V', $__astroPHP_M, $t192)[1]) + (__mul32($l6, 20))) & 0xFFFFFFFF;
$t193 = $l6 + 8; $t194 = $l8; if ($t193 < 0 || $t193 + 1 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255);
$t195 = $l6; $t196 = $l11; if ($t195 < 0 || $t195 + 8 > $__astroPHP_N) __oob($t195);
__st64($__astroPHP_M, $t195, $t196);
$t197 = $l4 + 64; if ($t197 < 0 || $t197 + 8 > $__astroPHP_N) __oob($t197);
$t198 = $l6 + 9; $t199 = unpack('P', $__astroPHP_M, $t197)[1]; if ($t198 < 0 || $t198 + 8 > $__astroPHP_N) __oob($t198);
__st64($__astroPHP_M, $t198, $t199);
$t200 = $l4 + 71; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$t201 = $l6 + 16; $t202 = unpack('V', $__astroPHP_M, $t200)[1]; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$l11 = $l11;
$l6 = $l5;
continue 2;
} while (false);
break;
}
do {
$t203 = ($l5 === $l9);
if ($t203) { break 1; }
$l6 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t204 = (($l6 + 8) & 0xFFFFFFFF); if ($t204 < 0 || $t204 + 1 > $__astroPHP_N) __oob($t204);
$t205 = ((ord($__astroPHP_M[$t204])) === 255);
if ($t205) { break 2; }
$l5 = ($l6 + 20) & 0xFFFFFFFF;
$l6 = $l5;
$t206 = ($l5 !== $l9);
if ($t206) { continue 1; }
break;
}
} while (false);
C558::f558(($l4 + 64) & 0xFFFFFFFF, $l1, 0, 0);
$t207 = $l3 + 8; if ($t207 < 0 || $t207 + 8 > $__astroPHP_N) __oob($t207);
$t208 = $l4 + 56; $t209 = unpack('P', $__astroPHP_M, $t207)[1]; if ($t208 < 0 || $t208 + 8 > $__astroPHP_N) __oob($t208);
__st64($__astroPHP_M, $t208, $t209);
$t210 = $l3; if ($t210 < 0 || $t210 + 8 > $__astroPHP_N) __oob($t210);
$t211 = $l4 + 48; $t212 = unpack('P', $__astroPHP_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroPHP_N) __oob($t211);
__st64($__astroPHP_M, $t211, $t212);
$t213 = C544::f544($l1, $l7, 0, ($l4 + 64) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
$l8 = $t213;
$t214 = $l1 + 548; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$l9 = unpack('V', $__astroPHP_M, $t214)[1];
do {
do {
$t215 = $l1 + 544; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$l6 = unpack('V', $__astroPHP_M, $t215)[1];
$t216 = $l6 + 8; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$l5 = unpack('V', $__astroPHP_M, $t216)[1];
$t217 = $l5 + 16; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$l7 = unpack('V', $__astroPHP_M, $t217)[1];
$t218 = ($l7 >= 76);
if ($t218) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l7 = (($l7 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t219 = $l5; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$t220 = ($l7 < (unpack('V', $__astroPHP_M, $t219)[1]));
if ($t220) { break 1; }
$t221 = $l5 + 16; $t222 = $l7; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$l3 = $l7;
} while (false);
$l5 = $l3;
$l3 = $l5;
do {
$t223 = $l5;
if ($t223) { break 1; }
$t224 = C1786::f1786($l6, 4, 76);
$l3 = $t224;
} while (false);
$l3 = $l3;
$t225 = ($l3 === 0);
if ($t225) { break 2; }
$t226 = $l3 + 72; $t227 = 0; if ($t226 < 0 || $t226 + 1 > $__astroPHP_N) __oob($t226);
$__astroPHP_M[$t226] = chr($t227 & 255);
$t228 = $l3 + 64; $t229 = -4294967296; if ($t228 < 0 || $t228 + 8 > $__astroPHP_N) __oob($t228);
__st64($__astroPHP_M, $t228, $t229);
$t230 = $l3 + 60; $t231 = 2; if ($t230 < 0 || $t230 + 1 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255);
$t232 = $l3 + 28; $t233 = $l6; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = $l3 + 24; $t235 = 0; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255); $__astroPHP_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroPHP_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroPHP_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l3 + 16; $t237 = 4; if ($t236 < 0 || $t236 + 8 > $__astroPHP_N) __oob($t236);
__st64($__astroPHP_M, $t236, $t237);
$t238 = $l3 + 12; $t239 = $l8; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$t240 = $l3 + 8; $t241 = 34; if ($t240 < 0 || $t240 + 1 > $__astroPHP_N) __oob($t240);
$__astroPHP_M[$t240] = chr($t241 & 255);
$t242 = $l3 + 4; $t243 = $l9; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$__astroPHP_M[$t242] = chr($t243 & 255); $__astroPHP_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroPHP_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroPHP_M[$t242 + 3] = chr(($t243 >> 24) & 255);
$t244 = $l3; $t245 = $l2; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$__astroPHP_M[$t244] = chr($t245 & 255); $__astroPHP_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroPHP_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroPHP_M[$t244 + 3] = chr(($t245 >> 24) & 255);
do {
$t246 = $l1 + 553; if ($t246 < 0 || $t246 + 1 > $__astroPHP_N) __oob($t246);
$t247 = (__s32((__s8_32(ord($__astroPHP_M[$t246])))) > __s32(4294967295));
if ($t247) { break 1; }
C445::f445(($l1 + 360) & 0xFFFFFFFF, $l3);
} while (false);
$l3 = $l3;
$l1 = 67;
break 4;
} while (false);
C1904::f1904(1079948, 43, ($l4 + 127) & 0xFFFFFFFF, 1080024, 1081828);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t248 = $l1 + 296; if ($t248 < 0 || $t248 + 8 > $__astroPHP_N) __oob($t248);
$t249 = (((((unpack('P', $__astroPHP_M, $t248)[1]) & 0xFFFFFFFF)) & 255) !== 18);
if ($t249) { break 1; }
$t250 = $l1 + 288; if ($t250 < 0 || $t250 + 8 > $__astroPHP_N) __oob($t250);
$l11 = unpack('P', $__astroPHP_M, $t250)[1];
$t251 = $l4 + 72; $t252 = 14; if ($t251 < 0 || $t251 + 1 > $__astroPHP_N) __oob($t251);
$__astroPHP_M[$t251] = chr($t252 & 255);
$t253 = $l4 + 64; $t254 = $l11; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$__astroPHP_M[$t253] = chr($t254 & 255); $__astroPHP_M[$t253 + 1] = chr(($t254 >> 8) & 255); $__astroPHP_M[$t253 + 2] = chr(($t254 >> 16) & 255); $__astroPHP_M[$t253 + 3] = chr(($t254 >> 24) & 255);
$t255 = $l4 + 68; $t256 = __shru64($l11, 32); if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$__astroPHP_M[$t255] = chr($t256 & 255); $__astroPHP_M[$t255 + 1] = chr(($t256 >> 8) & 255); $__astroPHP_M[$t255 + 2] = chr(($t256 >> 16) & 255); $__astroPHP_M[$t255 + 3] = chr(($t256 >> 24) & 255);
$t257 = C685::f685(($l4 + 64) & 0xFFFFFFFF);
$l5 = $t257;
do {
$t258 = $l1 + 328; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$l6 = unpack('V', $__astroPHP_M, $t258)[1];
$t259 = $l1 + 320; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$t260 = ($l6 !== (unpack('V', $__astroPHP_M, $t259)[1]));
if ($t260) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t261 = $l1 + 324; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$t262 = (((unpack('V', $__astroPHP_M, $t261)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t263 = $l5; if ($t262 < 0 || $t262 + 4 > $__astroPHP_N) __oob($t262);
$__astroPHP_M[$t262] = chr($t263 & 255); $__astroPHP_M[$t262 + 1] = chr(($t263 >> 8) & 255); $__astroPHP_M[$t262 + 2] = chr(($t263 >> 16) & 255); $__astroPHP_M[$t262 + 3] = chr(($t263 >> 24) & 255);
$t264 = $l1 + 328; $t265 = ($l6 + 1) & 0xFFFFFFFF; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$__astroPHP_M[$t264] = chr($t265 & 255); $__astroPHP_M[$t264 + 1] = chr(($t265 >> 8) & 255); $__astroPHP_M[$t264 + 2] = chr(($t265 >> 16) & 255); $__astroPHP_M[$t264 + 3] = chr(($t265 >> 24) & 255);
C484::f484($l1);
} while (false);
$t266 = $l3 + 8; if ($t266 < 0 || $t266 + 8 > $__astroPHP_N) __oob($t266);
$t267 = $l4 + 72; $t268 = unpack('P', $__astroPHP_M, $t266)[1]; if ($t267 < 0 || $t267 + 8 > $__astroPHP_N) __oob($t267);
__st64($__astroPHP_M, $t267, $t268);
$t269 = $l3; if ($t269 < 0 || $t269 + 8 > $__astroPHP_N) __oob($t269);
$t270 = $l4 + 64; $t271 = unpack('P', $__astroPHP_M, $t269)[1]; if ($t270 < 0 || $t270 + 8 > $__astroPHP_N) __oob($t270);
__st64($__astroPHP_M, $t270, $t271);
$t272 = C676::f676($l1, $l2, ($l4 + 64) & 0xFFFFFFFF);
$l3 = $t272;
$l1 = 67;
} while (false);
$l1 = $l1;
$l3 = $l3;
} while (false);
$t273 = $l0; $t274 = $l1; if ($t273 < 0 || $t273 + 1 > $__astroPHP_N) __oob($t273);
$__astroPHP_M[$t273] = chr($t274 & 255);
$t275 = $l0 + 4; $t276 = $l3; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
