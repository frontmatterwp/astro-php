<?php
namespace AstroPHP\Internal\Generated;
final class C588 {
public static function f588($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 12; $t2 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
$l5 = ($l1 + 236) & 0xFFFFFFFF;
$t3 = C1629::f1629($l5, ($l3 + 12) & 0xFFFFFFFF);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$l1 = 0;
$l2 = 255;
break 2;
} while (false);
do {
do {
$t5 = $l1 + 160; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = unpack('V', $__astroPHP_M, $t5)[1];
if ($t6) { break 1; }
$l6 = 2147483648;
break 2;
} while (false);
C231::f231(($l3 + 16) & 0xFFFFFFFF, ($l1 + 152) & 0xFFFFFFFF);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l9 = unpack('P', $__astroPHP_M, $t7)[1];
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
} while (false);
$t9 = $l1 + 312; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l10 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 312; $t11 = 0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 36; $t13 = $l9; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l3 + 32; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 296; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l3 + 72; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 288; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l3 + 64; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l1 + 72; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l3 + 24; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l1 + 64; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l3 + 16; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l1 + 328; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l3 + 92; $t30 = unpack('V', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 548; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l3 + 88; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 206; if ($t34 < 0 || $t34 + 2 > $__astroPHP_N) __oob($t34);
$t35 = $l3 + 52; $t36 = (ord($__astroPHP_M[$t34]) | (ord($__astroPHP_M[$t34 + 1]) << 8)); if ($t35 < 0 || $t35 + 2 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255);
$t37 = $l1 + 36; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l3 + 48; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1 + 56; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l3 + 44; $t42 = unpack('V', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 80; $t44 = $l10; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
C586::f586(($l3 + 108) & 0xFFFFFFFF, $l1);
$l6 = ($l1 + 312) & 0xFFFFFFFF;
do {
do {
do {
do {
$t45 = $l1 + 296; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ((ord($__astroPHP_M[$t45])) < 2);
if ($t46) { break 1; }
$t47 = $l1 + 312; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = unpack('V', $__astroPHP_M, $t47)[1];
if ($t48) { break 1; }
$t49 = $l3 + 116; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l7 = unpack('V', $__astroPHP_M, $t49)[1];
C587::f587($l3, $l1, ($l3 + 108) & 0xFFFFFFFF, $l2);
$t50 = $l3 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l8 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l2;
if ($t51) { break 3; }
$t52 = $l7;
if ($t52) { break 2; }
break 3;
} while (false);
$t53 = C1652::f1652($l5, $l4);
$t54 = $l3 + 84; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l7 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l3 + 80; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l8 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l3 + 92; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l4 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l3 + 88; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l2 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l3 + 64; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$l9 = unpack('P', $__astroPHP_M, $t58)[1];
$t59 = $l3 + 72; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$l10 = unpack('P', $__astroPHP_M, $t59)[1];
C207::f207($l1, ($l3 + 16) & 0xFFFFFFFF);
$t60 = $l1 + 296; $t61 = $l10; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l1 + 288; $t63 = $l9; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l1 + 548; $t65 = $l2; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
do {
$t66 = $l1 + 328; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l5 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = ($l5 < $l4);
if ($t67) { break 1; }
$t68 = $l1 + 328; $t69 = $l4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = ($l5 === $l4);
if ($t70) { break 1; }
$t71 = $l1 + 324; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l2 = ((unpack('V', $__astroPHP_M, $t71)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ($l5 - $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l5;
$t72 = $l5;
if ($t72) { continue 1; }
break;
}
} while (false);
do {
$t73 = $l6; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = ((unpack('V', $__astroPHP_M, $t73)[1]) === 0);
if ($t74) { break 1; }
C208::f208($l6);
} while (false);
$t75 = $l1 + 316; $t76 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 312; $t78 = $l8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$l1 = 0;
$l2 = 255;
break 3;
} while (false);
$t79 = $l1 + 296; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$t80 = ((ord($__astroPHP_M[$t79])) === 99);
if ($t80) { break 1; }
$t81 = C1652::f1652($l5, $l4);
$t82 = $l3 + 84; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l7 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l3 + 80; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l8 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l3 + 92; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l4 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l3 + 88; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l2 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l3 + 64; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$l9 = unpack('P', $__astroPHP_M, $t86)[1];
$t87 = $l3 + 72; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$l10 = unpack('P', $__astroPHP_M, $t87)[1];
C207::f207($l1, ($l3 + 16) & 0xFFFFFFFF);
$t88 = $l1 + 296; $t89 = $l10; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l1 + 288; $t91 = $l9; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
$t92 = $l1 + 548; $t93 = $l2; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
do {
$t94 = $l1 + 328; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l5 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ($l5 < $l4);
if ($t95) { break 1; }
$t96 = $l1 + 328; $t97 = $l4; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = ($l5 === $l4);
if ($t98) { break 1; }
$t99 = $l1 + 324; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l2 = ((unpack('V', $__astroPHP_M, $t99)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ($l5 - $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l5;
$t100 = $l5;
if ($t100) { continue 1; }
break;
}
} while (false);
do {
$t101 = $l6; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = ((unpack('V', $__astroPHP_M, $t101)[1]) === 0);
if ($t102) { break 1; }
C208::f208($l6);
} while (false);
$t103 = $l1 + 316; $t104 = $l7; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l1 + 312; $t106 = $l8; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
$l1 = 0;
$l2 = 255;
break 2;
} while (false);
do {
$t107 = $l3 + 32; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = (__s32((unpack('V', $__astroPHP_M, $t107)[1])) < __s32(2147483650));
if ($t108) { break 1; }
$l5 = ($l3 + 32) & 0xFFFFFFFF;
do {
$t109 = $l3 + 40; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l2 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = ($l2 === 0);
if ($t110) { break 1; }
$t111 = $l3 + 36; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l1 = unpack('V', $__astroPHP_M, $t111)[1];
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
C208::f208($l1);
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l4 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l2 = $l4;
$t112 = $l4;
if ($t112) { continue 1; }
break;
}
} while (false);
C112::f112($l5, 4, 4);
} while (false);
do {
$t113 = $l3 + 80; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = ((unpack('V', $__astroPHP_M, $t113)[1]) === 0);
if ($t114) { break 1; }
C208::f208(($l3 + 80) & 0xFFFFFFFF);
} while (false);
$l1 = $l8;
$l2 = 11;
} while (false);
$l1 = $l1;
$l2 = $l2;
} while (false);
$t115 = $l0 + 4; $t116 = $l1; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l0; $t118 = $l2; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255);
$__astroPHP_G0 = ($l3 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
