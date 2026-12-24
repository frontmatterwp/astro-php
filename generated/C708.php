<?php
namespace AstroPHP\Internal\Generated;
final class C708 {
public static function f708($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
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
$l1 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
C558::f558(($l1 + 28) & 0xFFFFFFFF, $l0, 0, 0);
do {
do {
do {
do {
do {
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 41);
if ($t2) { break 1; }
$t3 = C240::f240($l0);
$t4 = $t3;
if ($t4) { break 2; }
} while (false);
do {
$t5 = $l0 + 296; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) !== 44);
if ($t6) { break 1; }
$t7 = C240::f240($l0);
$t8 = $t7;
if ($t8) { break 3; }
} while (false);
do {
$t9 = $l0 + 296; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l3 = ((unpack('P', $__astroPHP_M, $t9)[1]) & 0xFFFFFFFF);
$t10 = (($l3 & 255) !== 143);
if ($t10) { break 1; }
$t11 = $l0 + 288; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 548; $t13 = __shru64((unpack('P', $__astroPHP_M, $t11)[1]), 32); if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C151::f151(($l1 + 96) & 0xFFFFFFFF, $l0);
$t14 = $l1 + 96; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l12 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 104; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 296; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l0 + 288; $t19 = $l12; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
} while (false);
$t20 = $l0 + 553; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l4 = ord($__astroPHP_M[$t20]);
do {
do {
$t21 = $l0 + 296; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l5 = ord($__astroPHP_M[$t21]);
$t22 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t22) { break 1; }
$t23 = C212::f212($l5);
$t24 = $t23;
if ($t24) { break 1; }
$l4 = 1;
break 2;
} while (false);
$l6 = $l4 & 4;
do {
do {
do {
$t25 = $l4 & 2;
if ($t25) { break 1; }
$l4 = (int)((($l5 & 255) === 88));
$t26 = ($l4 === 0);
if ($t26) { break 2; }
$l4 = $l4;
break 4;
} while (false);
$t27 = ($l6 === 0);
if ($t27) { break 2; }
$l4 = 0;
break 3;
} while (false);
$l4 = $l4;
$t28 = $l6;
if ($t28) { break 2; }
} while (false);
$l4 = (int)((($l5 & 255) === 5));
} while (false);
$l7 = $l4;
C649::f649(($l1 + 96) & 0xFFFFFFFF, $l0);
$t29 = $l1 + 104; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l6 = ord($__astroPHP_M[$t29]);
$t30 = $l1 + 100; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l4 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 96; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l5 = ord($__astroPHP_M[$t31]);
do {
do {
$t32 = (($l3 & 255) === 143);
if ($t32) { break 1; }
$t33 = $l0 + 296; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ((ord($__astroPHP_M[$t33])) + 4294967189) & 0xFFFFFFFF;
if ($t34 === 0) { break 1; } elseif ($t34 === 1) { break 2; } elseif ($t34 === 2) { break 2; } elseif ($t34 === 3) { break 1; } else { break 2; }
} while (false);
do {
$t35 = $l1 + 44; if ($t35 < 0 || $t35 + 2 > $__astroPHP_N) __oob($t35);
$l7 = (ord($__astroPHP_M[$t35]) | (ord($__astroPHP_M[$t35 + 1]) << 8));
$t36 = (($l7 & 61183) === 0);
if ($t36) { break 1; }
C401::f401($l0, ($l1 + 28) & 0xFFFFFFFF, 256, 1);
} while (false);
$t37 = $l0 + 288; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l8 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1 + 104; $t39 = 0; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1 + 80; $t41 = 0; if ($t40 < 0 || $t40 + 2 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255);
$t42 = $l1 + 64; $t43 = 0; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = C542::f542($l0, $l8, ($l1 + 96) & 0xFFFFFFFF, ($l7 & 256) >> (8 & 31), (int)((($l3 & 255) === 143)), 2, 1, ($l1 + 64) & 0xFFFFFFFF);
$l7 = $t44;
$t45 = $l0 + 548; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l8 = unpack('V', $__astroPHP_M, $t45)[1];
do {
do {
$t46 = $l0 + 544; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l9 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l9 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l3 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l3 + 16; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l10 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l10 >= 32);
if ($t49) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l10 = (($l10 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t50 = $l3; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l10 < (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 1; }
$t52 = $l3 + 16; $t53 = $l10; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$l0 = $l10;
} while (false);
$l3 = $l0;
$l0 = $l3;
do {
$t54 = $l3;
if ($t54) { break 1; }
$t55 = C1786::f1786($l9, 4, 32);
$l0 = $t55;
} while (false);
$l0 = $l0;
$t56 = ($l0 === 0);
if ($t56) { break 4; }
$t57 = $l0 + 31; $t58 = $l6; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
$t59 = $l0 + 30; $t60 = 0; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
$t61 = $l0 + 28; $t62 = 256; if ($t61 < 0 || $t61 + 2 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255);
$t63 = $l0 + 24; $t64 = 4294967295; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 20; $t66 = $l7; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0 + 16; $t68 = 19; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l0 + 12; $t70 = $l4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0 + 8; $t72 = $l5; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255);
$t73 = $l0 + 4; $t74 = $l8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l0; $t76 = $l2; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l0 = $l0;
break 6;
} while (false);
do {
$t77 = $l1 + 44; if ($t77 < 0 || $t77 + 2 > $__astroPHP_N) __oob($t77);
$t78 = ((((ord($__astroPHP_M[$t77]) | (ord($__astroPHP_M[$t77 + 1]) << 8))) & 61439) === 0);
if ($t78) { break 1; }
C401::f401($l0, ($l1 + 28) & 0xFFFFFFFF, 0, 1);
} while (false);
do {
do {
$t79 = ($l7 === 0);
if ($t79) { break 1; }
$t80 = $l0 + 296; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$t81 = ((ord($__astroPHP_M[$t80])) !== 99);
if ($t81) { break 2; }
} while (false);
do {
$t82 = $l0 + 296; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$t83 = ((ord($__astroPHP_M[$t82])) === 99);
if ($t83) { break 1; }
C149::f149($l0, 99);
} while (false);
$t84 = $l0 + 292; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l0 + 548; $t86 = unpack('V', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
C151::f151(($l1 + 96) & 0xFFFFFFFF, $l0);
$t87 = $l1 + 96; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$l12 = unpack('P', $__astroPHP_M, $t87)[1];
$t88 = $l1 + 104; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l0 + 296; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$t91 = $l0 + 288; $t92 = $l12; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
C177::f177(($l1 + 8) & 0xFFFFFFFF, $l0, 1);
$t93 = $l0 + 548; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l7 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l1 + 12; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l8 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l1 + 8; if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$l10 = ord($__astroPHP_M[$t95]);
do {
do {
$t96 = $l0 + 544; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l11 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = $l11 + 8; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l3 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = $l3 + 16; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l9 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = ($l9 >= 32);
if ($t99) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l9 = (($l9 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t100 = $l3; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = ($l9 < (unpack('V', $__astroPHP_M, $t100)[1]));
if ($t101) { break 1; }
$t102 = $l3 + 16; $t103 = $l9; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$l0 = $l9;
} while (false);
$l3 = $l0;
$l0 = $l3;
do {
$t104 = $l3;
if ($t104) { break 1; }
$t105 = C1786::f1786($l11, 4, 32);
$l0 = $t105;
} while (false);
$l0 = $l0;
$t106 = ($l0 === 0);
if ($t106) { break 4; }
$t107 = $l0 + 31; $t108 = $l6; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255);
$t109 = $l0 + 30; $t110 = 0; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255);
$t111 = $l0 + 28; $t112 = 0; if ($t111 < 0 || $t111 + 2 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255);
$t113 = $l0 + 24; $t114 = 4294967295; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
$t115 = $l0 + 20; $t116 = $l8; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l0 + 16; $t118 = $l10; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255);
$t119 = $l0 + 12; $t120 = $l4; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
$t121 = $l0 + 8; $t122 = $l5; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255);
$t123 = $l0 + 4; $t124 = $l7; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l0; $t126 = $l2; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$l0 = $l0;
break 6;
} while (false);
$t127 = (($l5 & 255) !== 64);
if ($t127) { break 4; }
$t128 = $l4 + 8; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$t129 = $l1 + 48; $t130 = unpack('P', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
$t131 = $l4 + 16; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = $l1 + 56; $t133 = unpack('V', $__astroPHP_M, $t131)[1]; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l4 + 4; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l5 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l4; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l7 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = $l4 + 16; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = $l1 + 104; $t138 = unpack('V', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l4 + 8; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l1 + 96; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
do {
do {
$t142 = $l0 + 544; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l9 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = $l9 + 8; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l8 = unpack('V', $__astroPHP_M, $t143)[1];
$t144 = $l8 + 16; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l10 = unpack('V', $__astroPHP_M, $t144)[1];
$t145 = ($l10 >= 28);
if ($t145) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l10 = (($l10 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t146 = $l8; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$t147 = ($l10 < (unpack('V', $__astroPHP_M, $t146)[1]));
if ($t147) { break 1; }
$t148 = $l8 + 16; $t149 = $l10; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$l3 = $l10;
} while (false);
$l8 = $l3;
$l3 = $l8;
do {
$t150 = $l8;
if ($t150) { break 1; }
$t151 = C1786::f1786($l9, 4, 28);
$l3 = $t151;
} while (false);
$l3 = $l3;
$t152 = ($l3 === 0);
if ($t152) { break 3; }
$t153 = $l3 + 4; $t154 = $l5; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l3; $t156 = $l7; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l3 + 20; $t158 = 4294967295; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
__st64($__astroPHP_M, $t157, $t158);
$t159 = $l1 + 96; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
$t160 = $l3 + 8; $t161 = unpack('P', $__astroPHP_M, $t159)[1]; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
__st64($__astroPHP_M, $t160, $t161);
$t162 = $l1 + 104; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = $l3 + 16; $t164 = unpack('V', $__astroPHP_M, $t162)[1]; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
do {
$t165 = $l0 + 296; if ($t165 < 0 || $t165 + 8 > $__astroPHP_N) __oob($t165);
$t166 = (((((unpack('P', $__astroPHP_M, $t165)[1]) & 0xFFFFFFFF)) & 255) !== 103);
if ($t166) { break 1; }
$t167 = $l0 + 288; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
$t168 = $l0 + 548; $t169 = __shru64((unpack('P', $__astroPHP_M, $t167)[1]), 32); if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
C151::f151(($l1 + 96) & 0xFFFFFFFF, $l0);
$t170 = $l1 + 96; if ($t170 < 0 || $t170 + 8 > $__astroPHP_N) __oob($t170);
$l12 = unpack('P', $__astroPHP_M, $t170)[1];
$t171 = $l1 + 104; if ($t171 < 0 || $t171 + 8 > $__astroPHP_N) __oob($t171);
$t172 = $l0 + 296; $t173 = unpack('P', $__astroPHP_M, $t171)[1]; if ($t172 < 0 || $t172 + 8 > $__astroPHP_N) __oob($t172);
__st64($__astroPHP_M, $t172, $t173);
$t174 = $l0 + 288; $t175 = $l12; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
__st64($__astroPHP_M, $t174, $t175);
C177::f177(($l1 + 16) & 0xFFFFFFFF, $l0, 1);
$t176 = $l1 + 16; if ($t176 < 0 || $t176 + 1 > $__astroPHP_N) __oob($t176);
$l8 = ord($__astroPHP_M[$t176]);
$t177 = $l1 + 20; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l10 = unpack('V', $__astroPHP_M, $t177)[1];
$t178 = $l1 + 100; $t179 = $l5; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l1 + 96; $t181 = $l7; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l1 + 48; if ($t182 < 0 || $t182 + 8 > $__astroPHP_N) __oob($t182);
$t183 = $l1 + 104; $t184 = unpack('P', $__astroPHP_M, $t182)[1]; if ($t183 < 0 || $t183 + 8 > $__astroPHP_N) __oob($t183);
__st64($__astroPHP_M, $t183, $t184);
$t185 = $l1 + 56; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$t186 = $l1 + 112; $t187 = unpack('V', $__astroPHP_M, $t185)[1]; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l1 + 116; $t189 = 4294967295; if ($t188 < 0 || $t188 + 8 > $__astroPHP_N) __oob($t188);
__st64($__astroPHP_M, $t188, $t189);
$t190 = C256::f256($l0, ($l1 + 96) & 0xFFFFFFFF);
$l5 = $t190;
$t191 = $l1 + 92; $t192 = 0; if ($t191 < 0 || $t191 + 1 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255);
$t193 = $l1 + 88; $t194 = 4294967295; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l1 + 84; $t196 = $l10; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255); $__astroPHP_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroPHP_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroPHP_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l1 + 80; $t198 = $l8; if ($t197 < 0 || $t197 + 1 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255);
$t199 = $l1 + 76; $t200 = $l5; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l1 + 72; $t202 = 0; if ($t201 < 0 || $t201 + 1 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255);
$t203 = $l1 + 64; $t204 = $l2; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l0 + 548; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$t206 = $l1 + 68; $t207 = unpack('V', $__astroPHP_M, $t205)[1]; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
C709::f709(($l1 + 96) & 0xFFFFFFFF, ($l0 + 252) & 0xFFFFFFFF, $l2, ($l1 + 64) & 0xFFFFFFFF);
} while (false);
$t208 = $l0 + 548; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$l7 = unpack('V', $__astroPHP_M, $t208)[1];
do {
do {
$t209 = $l0 + 544; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$l10 = unpack('V', $__astroPHP_M, $t209)[1];
$t210 = $l10 + 8; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$l5 = unpack('V', $__astroPHP_M, $t210)[1];
$t211 = $l5 + 16; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l8 = unpack('V', $__astroPHP_M, $t211)[1];
$t212 = ($l8 >= 32);
if ($t212) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l8 = (($l8 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t213 = $l5; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$t214 = ($l8 < (unpack('V', $__astroPHP_M, $t213)[1]));
if ($t214) { break 1; }
$t215 = $l5 + 16; $t216 = $l8; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$__astroPHP_M[$t215] = chr($t216 & 255); $__astroPHP_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroPHP_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroPHP_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$l0 = $l8;
} while (false);
$l5 = $l0;
$l0 = $l5;
do {
$t217 = $l5;
if ($t217) { break 1; }
$t218 = C1786::f1786($l10, 4, 32);
$l0 = $t218;
} while (false);
$l0 = $l0;
$t219 = ($l0 === 0);
if ($t219) { break 3; }
$t220 = $l0 + 31; $t221 = $l6; if ($t220 < 0 || $t220 + 1 > $__astroPHP_N) __oob($t220);
$__astroPHP_M[$t220] = chr($t221 & 255);
$t222 = $l0 + 30; $t223 = 1; if ($t222 < 0 || $t222 + 1 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255);
$t224 = $l0 + 28; $t225 = 0; if ($t224 < 0 || $t224 + 2 > $__astroPHP_N) __oob($t224);
$__astroPHP_M[$t224] = chr($t225 & 255); $__astroPHP_M[$t224 + 1] = chr(($t225 >> 8) & 255);
$t226 = $l0 + 24; $t227 = 4294967295; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$__astroPHP_M[$t226] = chr($t227 & 255); $__astroPHP_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroPHP_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroPHP_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l0 + 20; $t229 = $l3; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255); $__astroPHP_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroPHP_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroPHP_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l0 + 16; $t231 = 7; if ($t230 < 0 || $t230 + 1 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255);
$t232 = $l0 + 12; $t233 = $l4; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = $l0 + 8; $t235 = 64; if ($t234 < 0 || $t234 + 1 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255);
$t236 = $l0 + 4; $t237 = $l7; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255); $__astroPHP_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroPHP_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroPHP_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l0; $t239 = $l2; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$__astroPHP_M[$t238] = chr($t239 & 255); $__astroPHP_M[$t238 + 1] = chr(($t239 >> 8) & 255); $__astroPHP_M[$t238 + 2] = chr(($t239 >> 16) & 255); $__astroPHP_M[$t238 + 3] = chr(($t239 >> 24) & 255);
$l0 = $l0;
break 5;
} while (false);
$t240 = C707::f707($l0, $l2, 1, ($l1 + 28) & 0xFFFFFFFF);
$l0 = $t240;
break 4;
} while (false);
$t241 = C707::f707($l0, $l2, 2, ($l1 + 28) & 0xFFFFFFFF);
$l0 = $t241;
break 3;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t242 = C139::f139($l0);
$l0 = $t242;
} while (false);
$__astroPHP_G0 = ($l1 + 128) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
