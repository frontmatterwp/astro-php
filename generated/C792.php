<?php
namespace AstroPHP\Internal\Generated;
final class C792 {
public static function f792($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 176) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
C775::f775(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
do {
do {
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l15 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = (($l15 & 256) === 0);
if ($t4) { break 1; }
$l1 = $l5;
$l4 = $l4;
break 2;
} while (false);
$l6 = ($l2 + 80) & 0xFFFFFFFF;
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$t5 = $l1 + 288; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l16 = unpack('P', $__astroPHP_M, $t5)[1];
$l15 = $l15;
$l4 = $l4;
$l5 = $l5;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l16 = $l16;
$l5 = $l5;
$l8 = $l5;
$l4 = $l4;
$l9 = $l4;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l15 = $l15;
$l10 = ($l15 & 0xFFFFFFFF);
$l11 = $l10 & 255;
$t6 = ($l11 + 4294967188) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 11; } elseif ($t6 === 2) { break 11; } elseif ($t6 === 3) { break 11; } elseif ($t6 === 4) { break 11; } elseif ($t6 === 5) { break 11; } elseif ($t6 === 6) { break 11; } elseif ($t6 === 7) { break 11; } elseif ($t6 === 8) { break 11; } elseif ($t6 === 9) { break 11; } elseif ($t6 === 10) { break 11; } elseif ($t6 === 11) { break 11; } elseif ($t6 === 12) { break 11; } elseif ($t6 === 13) { break 11; } elseif ($t6 === 14) { break 11; } elseif ($t6 === 15) { break 11; } elseif ($t6 === 16) { break 11; } elseif ($t6 === 17) { break 11; } elseif ($t6 === 18) { break 3; } else { break 1; }
} while (false);
do {
$t7 = ($l11 === 96);
if ($t7) { break 1; }
$l8 = $l5;
$l9 = $l4;
break 11;
} while (false);
do {
$t8 = (((($l10 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t8) { break 1; }
$t9 = $l1 + 298; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (((ord($__astroPHP_M[$t9])) & 1) === 0);
if ($t10) { break 1; }
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t11 = $l1 + 292; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 548; $t13 = unpack('V', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l1);
$t14 = $l2 + 96; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l16 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 104; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 296; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l1 + 288; $t19 = $l16; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l1 + 548; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l10 = unpack('V', $__astroPHP_M, $t20)[1];
do {
do {
$t21 = $l1 + 544; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l12 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l12 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l9 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l9 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l11 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l11 >= 24);
if ($t24) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$l11 = (($l11 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t25 = $l9; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l11 < (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
$t27 = $l9 + 16; $t28 = $l11; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l8 = $l11;
} while (false);
$l9 = $l8;
$l8 = $l9;
do {
$t29 = $l9;
if ($t29) { break 1; }
$t30 = C1786::f1786($l12, 4, 24);
$l8 = $t30;
} while (false);
$l8 = $l8;
$t31 = ($l8 === 0);
if ($t31) { break 13; }
$t32 = $l8 + 20; $t33 = 1; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l8 + 16; $t35 = 4294967295; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l8 + 12; $t37 = $l4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l8 + 8; $t39 = $l5; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l8 + 4; $t41 = $l10; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l8; $t43 = $l3; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l4 = $l8;
$l5 = 36;
break 8;
} while (false);
do {
$t44 = (((($l10 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t44) { break 1; }
$t45 = $l1 + 298; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = (((ord($__astroPHP_M[$t45])) & 1) === 0);
if ($t46) { break 1; }
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t47 = $l1 + 292; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 548; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l1);
$t50 = $l2 + 96; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l16 = unpack('P', $__astroPHP_M, $t50)[1];
$t51 = $l2 + 104; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l1 + 296; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 288; $t55 = $l16; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = C757::f757($l1, 0);
$t57 = $t56;
if ($t57) { break 4; }
do {
$t58 = $l1 + 296; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$t59 = ((ord($__astroPHP_M[$t58])) === 131);
if ($t59) { break 1; }
C149::f149($l1, 131);
} while (false);
$t60 = $l1 + 292; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l1 + 548; $t62 = unpack('V', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l1);
$t63 = $l2 + 96; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$l16 = unpack('P', $__astroPHP_M, $t63)[1];
$t64 = $l2 + 104; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l1 + 296; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
$t67 = $l1 + 288; $t68 = $l16; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l1 + 548; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l10 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l1 + 544; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l12 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l12 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l9 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l9 + 16; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l11 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = ($l11 >= 20);
if ($t73) { break 2; }
$l8 = 0;
break 3;
} while (false);
$t74 = $l1 + 312; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$l17 = unpack('P', $__astroPHP_M, $t74)[1];
$t75 = $l1 + 312; $t76 = 0; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 64; $t78 = $l16; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l2 + 72; $t80 = $l15; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l1 + 72; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l2 + 24; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l1 + 64; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l2 + 16; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l1 + 328; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l2 + 92; $t89 = unpack('V', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l1 + 548; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = $l2 + 88; $t92 = unpack('V', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l1 + 206; if ($t93 < 0 || $t93 + 2 > $__astroPHP_N) __oob($t93);
$t94 = $l2 + 52; $t95 = (ord($__astroPHP_M[$t93]) | (ord($__astroPHP_M[$t93 + 1]) << 8)); if ($t94 < 0 || $t94 + 2 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255);
$t96 = $l1 + 36; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = $l2 + 48; $t98 = unpack('V', $__astroPHP_M, $t96)[1]; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l1 + 56; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = $l2 + 44; $t101 = unpack('V', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1 + 160; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l8 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = $l2 + 36; $t104 = $l8; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l2 + 32; $t106 = ($l8) ? 2147483649 : 2147483648; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$t107 = $l2 + 80; $t108 = $l17; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
do {
$t109 = (((($l10 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t109) { break 1; }
$t110 = $l1 + 298; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$t111 = (((ord($__astroPHP_M[$t110])) & 1) === 0);
if ($t111) { break 1; }
C150::f150($l1, ($l16 & 0xFFFFFFFF), ((__shru64($l16, 32)) & 0xFFFFFFFF));
} while (false);
$t112 = $l1 + 292; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l1 + 548; $t114 = unpack('V', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l1);
$t115 = $l2 + 96; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$l16 = unpack('P', $__astroPHP_M, $t115)[1];
$t116 = $l2 + 104; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$t117 = $l1 + 296; $t118 = unpack('P', $__astroPHP_M, $t116)[1]; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l1 + 288; $t120 = $l16; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = C757::f757($l1, 0);
$t122 = $t121;
if ($t122) { break 9; }
$t123 = $l1 + 548; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l10 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = $l1 + 544; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l12 = unpack('V', $__astroPHP_M, $t124)[1];
$t125 = $l12 + 8; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l9 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = $l9 + 16; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$l11 = unpack('V', $__astroPHP_M, $t126)[1];
$t127 = ($l11 >= 24);
if ($t127) { break 4; }
$l8 = 0;
break 5;
} while (false);
$l8 = 0;
$l11 = (($l11 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t128 = $l9; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = ($l11 < (unpack('V', $__astroPHP_M, $t128)[1]));
if ($t129) { break 1; }
$t130 = $l9 + 16; $t131 = $l11; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$l8 = $l11;
} while (false);
$l9 = $l8;
$l8 = $l9;
do {
$t132 = $l9;
if ($t132) { break 1; }
$t133 = C1786::f1786($l12, 4, 20);
$l8 = $t133;
} while (false);
$l8 = $l8;
$t134 = ($l8 === 0);
if ($t134) { break 9; }
$t135 = $l8 + 16; $t136 = 4294967295; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l8 + 12; $t138 = $l4; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l8 + 8; $t140 = $l5; if ($t139 < 0 || $t139 + 1 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255);
$t141 = $l8 + 4; $t142 = $l10; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
$t143 = $l8; $t144 = $l3; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$l4 = $l8;
$l5 = 14;
break 4;
} while (false);
C184::f184($l2, $l1);
$t145 = $l2 + 4; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l10 = unpack('V', $__astroPHP_M, $t145)[1];
$t146 = $l2; if ($t146 < 0 || $t146 + 1 > $__astroPHP_N) __oob($t146);
$l11 = ord($__astroPHP_M[$t146]);
do {
$t147 = $l1 + 296; if ($t147 < 0 || $t147 + 1 > $__astroPHP_N) __oob($t147);
$t148 = ((ord($__astroPHP_M[$t147])) === 131);
if ($t148) { break 1; }
C149::f149($l1, 131);
} while (false);
$t149 = $l1 + 292; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$t150 = $l1 + 548; $t151 = unpack('V', $__astroPHP_M, $t149)[1]; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
C151::f151(($l2 + 96) & 0xFFFFFFFF, $l1);
$t152 = $l2 + 96; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
$l16 = unpack('P', $__astroPHP_M, $t152)[1];
$t153 = $l2 + 104; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
$t154 = $l1 + 296; $t155 = unpack('P', $__astroPHP_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
__st64($__astroPHP_M, $t154, $t155);
$t156 = $l1 + 288; $t157 = $l16; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
__st64($__astroPHP_M, $t156, $t157);
$t158 = $l1 + 548; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$l12 = unpack('V', $__astroPHP_M, $t158)[1];
do {
do {
$t159 = $l1 + 544; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l13 = unpack('V', $__astroPHP_M, $t159)[1];
$t160 = $l13 + 8; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$l9 = unpack('V', $__astroPHP_M, $t160)[1];
$t161 = $l9 + 16; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l14 = unpack('V', $__astroPHP_M, $t161)[1];
$t162 = ($l14 >= 28);
if ($t162) { break 1; }
$l8 = 0;
break 2;
} while (false);
$l8 = 0;
$l14 = (($l14 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t163 = $l9; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$t164 = ($l14 < (unpack('V', $__astroPHP_M, $t163)[1]));
if ($t164) { break 1; }
$t165 = $l9 + 16; $t166 = $l14; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$l8 = $l14;
} while (false);
$l9 = $l8;
$l8 = $l9;
do {
$t167 = $l9;
if ($t167) { break 1; }
$t168 = C1786::f1786($l13, 4, 28);
$l8 = $t168;
} while (false);
$l8 = $l8;
$t169 = ($l8 === 0);
if ($t169) { break 8; }
$t170 = $l8 + 24; $t171 = 4294967295; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l8 + 20; $t173 = $l10; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l8 + 16; $t175 = $l11; if ($t174 < 0 || $t174 + 1 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255);
$t176 = $l8 + 12; $t177 = $l4; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l8 + 8; $t179 = $l5; if ($t178 < 0 || $t178 + 1 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255);
$t180 = $l8 + 4; $t181 = $l12; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l8; $t183 = $l3; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$l4 = $l8;
$l5 = 19;
break 3;
} while (false);
$l8 = 0;
$l11 = (($l11 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t184 = $l9; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$t185 = ($l11 < (unpack('V', $__astroPHP_M, $t184)[1]));
if ($t185) { break 1; }
$t186 = $l9 + 16; $t187 = $l11; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$l8 = $l11;
} while (false);
$l9 = $l8;
$l8 = $l9;
do {
$t188 = $l9;
if ($t188) { break 1; }
$t189 = C1786::f1786($l12, 4, 24);
$l8 = $t189;
} while (false);
$l9 = $l8;
$t190 = ($l9 === 0);
if ($t190) { break 6; }
$t191 = $l9 + 16; $t192 = 4294967295; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255); $__astroPHP_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroPHP_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroPHP_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = $l9 + 12; $t194 = $l4; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
$t195 = $l9 + 8; $t196 = $l5; if ($t195 < 0 || $t195 + 1 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255);
$t197 = $l9 + 4; $t198 = $l10; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l9; $t200 = $l3; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l9 + 20; $t202 = 1; if ($t201 < 0 || $t201 + 1 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255);
do {
$t203 = $l2 + 32; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$t204 = (__s32((unpack('V', $__astroPHP_M, $t203)[1])) < __s32(2147483650));
if ($t204) { break 1; }
do {
$t205 = $l2 + 40; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l5 = unpack('V', $__astroPHP_M, $t205)[1];
$t206 = ($l5 === 0);
if ($t206) { break 1; }
$t207 = $l2 + 36; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$l4 = unpack('V', $__astroPHP_M, $t207)[1];
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l8 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l8;
$t208 = $l8;
if ($t208) { continue 1; }
break;
}
} while (false);
C112::f112($l7, 4, 4);
} while (false);
do {
$t209 = $l2 + 80; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$t210 = ((unpack('V', $__astroPHP_M, $t209)[1]) === 0);
if ($t210) { break 1; }
C208::f208($l6);
} while (false);
$l4 = $l9;
$l5 = 35;
} while (false);
$t211 = $l1 + 288; if ($t211 < 0 || $t211 + 8 > $__astroPHP_N) __oob($t211);
$l16 = unpack('P', $__astroPHP_M, $t211)[1];
$t212 = $l1 + 296; if ($t212 < 0 || $t212 + 8 > $__astroPHP_N) __oob($t212);
$l17 = unpack('P', $__astroPHP_M, $t212)[1];
$l15 = $l17;
$l9 = $l4;
$l4 = $l9;
$l8 = $l5;
$l5 = $l8;
$l8 = $l8;
$l9 = $l9;
$t213 = (($l17 & 256) === 0);
if ($t213) { continue 1; }
break;
}
} while (false);
$l1 = $l8;
$l4 = $l9;
break 2;
} while (false);
__copy($__astroPHP_M, ($l2 + 96) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 80);
$t214 = $l2 + 164; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$l3 = unpack('V', $__astroPHP_M, $t214)[1];
$t215 = $l2 + 160; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$l12 = unpack('V', $__astroPHP_M, $t215)[1];
$t216 = $l2 + 172; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$l9 = unpack('V', $__astroPHP_M, $t216)[1];
$t217 = $l2 + 168; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$l8 = unpack('V', $__astroPHP_M, $t217)[1];
$t218 = $l2 + 144; if ($t218 < 0 || $t218 + 8 > $__astroPHP_N) __oob($t218);
$l16 = unpack('P', $__astroPHP_M, $t218)[1];
$t219 = $l2 + 152; if ($t219 < 0 || $t219 + 8 > $__astroPHP_N) __oob($t219);
$l15 = unpack('P', $__astroPHP_M, $t219)[1];
C207::f207($l1, ($l2 + 96) & 0xFFFFFFFF);
$t220 = $l1 + 296; $t221 = $l15; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
__st64($__astroPHP_M, $t220, $t221);
$t222 = $l1 + 288; $t223 = $l16; if ($t222 < 0 || $t222 + 8 > $__astroPHP_N) __oob($t222);
__st64($__astroPHP_M, $t222, $t223);
$t224 = $l1 + 548; $t225 = $l8; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$__astroPHP_M[$t224] = chr($t225 & 255); $__astroPHP_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroPHP_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroPHP_M[$t224 + 3] = chr(($t225 >> 24) & 255);
$l11 = ($l1 + 312) & 0xFFFFFFFF;
do {
$t226 = $l1 + 328; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$l10 = unpack('V', $__astroPHP_M, $t226)[1];
$t227 = ($l10 < $l9);
if ($t227) { break 1; }
$t228 = $l1 + 328; $t229 = $l9; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255); $__astroPHP_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroPHP_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroPHP_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = ($l10 === $l9);
if ($t230) { break 1; }
$t231 = $l1 + 324; if ($t231 < 0 || $t231 + 4 > $__astroPHP_N) __oob($t231);
$l8 = ((unpack('V', $__astroPHP_M, $t231)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = ($l10 - $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C208::f208($l8);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l9 = $l10;
$t232 = $l10;
if ($t232) { continue 1; }
break;
}
} while (false);
do {
$t233 = $l11; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$t234 = ((unpack('V', $__astroPHP_M, $t233)[1]) === 0);
if ($t234) { break 1; }
C208::f208($l11);
} while (false);
$t235 = $l1 + 316; $t236 = $l3; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$__astroPHP_M[$t235] = chr($t236 & 255); $__astroPHP_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroPHP_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroPHP_M[$t235 + 3] = chr(($t236 >> 24) & 255);
$t237 = $l1 + 312; $t238 = $l12; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$__astroPHP_M[$t237] = chr($t238 & 255); $__astroPHP_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroPHP_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroPHP_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$l1 = $l5;
$l4 = $l4;
} while (false);
$t239 = $l0; $t240 = $l1; if ($t239 < 0 || $t239 + 1 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255);
$t241 = $l0 + 4; $t242 = $l4; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255); $__astroPHP_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroPHP_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroPHP_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 176) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
