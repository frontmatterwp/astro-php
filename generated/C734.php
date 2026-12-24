<?php
namespace AstroPHP\Internal\Generated;
final class C734 {
public static function f734($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 160) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 312; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l11 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 88; $t5 = $l11; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l12 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l4 + 80; $t8 = $l12; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 72; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l4 + 40; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 64; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l4 + 32; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 328; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l4 + 108; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l4 + 104; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 206; if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$t22 = $l4 + 68; $t23 = (ord($__astroPHP_M[$t21]) | (ord($__astroPHP_M[$t21 + 1]) << 8)); if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255);
$t24 = $l1 + 36; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l4 + 64; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 56; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l4 + 60; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 160; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l5 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l4 + 52; $t32 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l4 + 48; $t34 = ($l5) ? 2147483649 : 2147483648; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l4 + 96; $t36 = $l10; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
do {
$t37 = (((((($l11 & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t37) { break 1; }
$t38 = $l1 + 298; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$t39 = (((ord($__astroPHP_M[$t38])) & 1) === 0);
if ($t39) { break 1; }
C150::f150($l1, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t40 = $l1 + 292; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l1 + 548; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
C151::f151(($l4 + 112) & 0xFFFFFFFF, $l1);
$t43 = $l4 + 112; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l11 = unpack('P', $__astroPHP_M, $t43)[1];
$t44 = $l4 + 120; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l10 = unpack('P', $__astroPHP_M, $t44)[1];
$t45 = $l1 + 296; $t46 = $l10; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l1 + 288; $t48 = $l11; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
do {
do {
do {
do {
do {
do {
$t49 = (($l10 & 256) !== 0);
if ($t49) { break 1; }
$t50 = (((($l10 & 0xFFFFFFFF)) & 255) === 22);
if ($t50) { break 2; }
} while (false);
$l6 = ($l1 + 312) & 0xFFFFFFFF;
$t51 = $l4 + 100; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l7 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l4 + 96; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l8 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l4 + 108; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l3 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l4 + 104; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l5 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l4 + 80; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$l10 = unpack('P', $__astroPHP_M, $t55)[1];
$t56 = $l4 + 88; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$l11 = unpack('P', $__astroPHP_M, $t56)[1];
C207::f207($l1, ($l4 + 32) & 0xFFFFFFFF);
$t57 = $l1 + 296; $t58 = $l11; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l1 + 288; $t60 = $l10; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l1 + 548; $t62 = $l5; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
do {
$t63 = $l1 + 328; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l9 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = ($l9 < $l3);
if ($t64) { break 1; }
$t65 = $l1 + 328; $t66 = $l3; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = ($l9 === $l3);
if ($t67) { break 1; }
$t68 = $l1 + 324; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l5 = ((unpack('V', $__astroPHP_M, $t68)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l9 - $l3) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C208::f208($l5);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l9 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l9;
$t69 = $l9;
if ($t69) { continue 1; }
break;
}
} while (false);
do {
$t70 = $l6; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ((unpack('V', $__astroPHP_M, $t70)[1]) === 0);
if ($t71) { break 1; }
C208::f208($l6);
} while (false);
$t72 = $l1 + 316; $t73 = $l7; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 312; $t75 = $l8; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l1 + 552; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$t77 = ord($__astroPHP_M[$t76]);
if ($t77) { break 2; }
break 4;
} while (false);
C735::f735(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, 1, $l3);
$t78 = $l4 + 12; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l9 = unpack('V', $__astroPHP_M, $t78)[1];
do {
$t79 = $l4 + 48; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = (__s32((unpack('V', $__astroPHP_M, $t79)[1])) < __s32(2147483650));
if ($t80) { break 1; }
$l2 = ($l4 + 48) & 0xFFFFFFFF;
do {
$t81 = $l4 + 56; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = ($l5 === 0);
if ($t82) { break 1; }
$t83 = $l4 + 52; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l1 = unpack('V', $__astroPHP_M, $t83)[1];
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C208::f208($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l3 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l3;
$t84 = $l3;
if ($t84) { continue 1; }
break;
}
} while (false);
C112::f112($l2, 4, 4);
} while (false);
$t85 = $l4 + 96; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = ((unpack('V', $__astroPHP_M, $t85)[1]) === 0);
if ($t86) { break 2; }
C208::f208(($l4 + 96) & 0xFFFFFFFF);
break 2;
} while (false);
$t87 = C227::f227($l1);
$t88 = ($t87 === 0);
if ($t88) { break 2; }
$t89 = $l1 + 553; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$l5 = ord($__astroPHP_M[$t89]);
C697::f697(($l4 + 112) & 0xFFFFFFFF, $l1);
$t90 = $l4 + 128; if ($t90 < 0 || $t90 + 2 > $__astroPHP_N) __oob($t90);
$l3 = (ord($__astroPHP_M[$t90]) | (ord($__astroPHP_M[$t90 + 1]) << 8));
$t91 = $l1 + 553; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$t92 = $l1 + 553; $t93 = ((($l3 & 1) ? 64 : 0) | ((ord($__astroPHP_M[$t91])) & 251)) | (($l3 >> (6 & 31)) & 4); if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255);
$t94 = $l4 + 152; $t95 = 0; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l4 + 144; $t97 = 4; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
__st64($__astroPHP_M, $t96, $t97);
$t98 = $l1 + 544; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l4 + 156; $t100 = unpack('V', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
C698::f698(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, ($l4 + 112) & 0xFFFFFFFF, ($l4 + 144) & 0xFFFFFFFF);
$t101 = $l4 + 20; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l3 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = $l4 + 16; if ($t102 < 0 || $t102 + 1 > $__astroPHP_N) __oob($t102);
$l9 = ord($__astroPHP_M[$t102]);
$t103 = $l1 + 553; $t104 = $l5; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255);
$l1 = $l3;
$l5 = $l9;
break 3;
} while (false);
$l1 = $l9;
$l5 = 33;
break 2;
} while (false);
C736::f736(($l4 + 24) & 0xFFFFFFFF, $l1);
$t105 = $l4 + 28; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l1 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l4 + 24; if ($t106 < 0 || $t106 + 1 > $__astroPHP_N) __oob($t106);
$l5 = ord($__astroPHP_M[$t106]);
} while (false);
$t107 = $l0 + 4; $t108 = $l1; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l0; $t110 = $l5; if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255);
$__astroPHP_G0 = ($l4 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
