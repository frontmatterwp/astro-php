<?php
namespace AstroPHP\Internal\Generated;
final class C755 {
public static function f755($l0) {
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
$l1 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
$l2 = 1;
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l10 = unpack('P', $__astroPHP_M, $t1)[1];
$l3 = ($l10 & 0xFFFFFFFF);
$l4 = $l3 & 255;
$t2 = ($l4 + 4294967189) & 0xFFFFFFFF;
if ($t2 === 0) { break 8; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
do {
$t3 = ($l4 !== 27);
if ($t3) { break 1; }
$l2 = 1;
break 8;
} while (false);
$t4 = ($l4 !== 49);
if ($t4) { break 2; }
} while (false);
$t5 = $l0 + 312; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 312; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 48; $t9 = $l9; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l1 + 56; $t11 = $l10; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 72; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l0 + 64; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l1; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l0 + 328; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 76; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 548; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 72; $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0 + 206; if ($t24 < 0 || $t24 + 2 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 36; $t26 = (ord($__astroPHP_M[$t24]) | (ord($__astroPHP_M[$t24 + 1]) << 8)); if ($t25 < 0 || $t25 + 2 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255);
$t27 = $l0 + 36; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 32; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 56; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 28; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 160; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l2 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l1 + 20; $t35 = $l2; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1 + 16; $t37 = ($l2) ? 2147483649 : 2147483648; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 316; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l7 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l1 + 68; $t40 = $l7; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 64; $t42 = $l5; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
do {
$t43 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t43) { break 1; }
$t44 = $l0 + 298; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = (((ord($__astroPHP_M[$t44])) & 1) === 0);
if ($t45) { break 1; }
C150::f150($l0, ($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
} while (false);
$l8 = ($l0 + 312) & 0xFFFFFFFF;
$t46 = $l0 + 292; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l0 + 548; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
C151::f151(($l1 + 80) & 0xFFFFFFFF, $l0);
$t49 = $l1 + 80; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l11 = unpack('P', $__astroPHP_M, $t49)[1];
$t50 = $l1 + 88; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l12 = unpack('P', $__astroPHP_M, $t50)[1];
$t51 = $l0 + 296; $t52 = $l12; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l0 + 288; $t54 = $l11; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
do {
do {
do {
do {
$l2 = $l3 & 255;
$t55 = ($l2 === 49);
if ($t55) { break 1; }
$t56 = ($l2 !== 110);
if ($t56) { break 6; }
$l2 = (($l12 & 0xFFFFFFFF)) & 255;
$t57 = ($l2 === 102);
if ($t57) { break 3; }
$t58 = ($l2 === 133);
if ($t58) { break 3; }
$t59 = C786::f786($l0);
$t60 = ($t59 === 0);
if ($t60) { break 2; }
do {
$t61 = $l0 + 296; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$l2 = ((ord($__astroPHP_M[$t61])) + 4294967197) & 0xFFFFFFFF;
$t62 = ($l2 > 27);
if ($t62) { break 1; }
$t63 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 134217747;
if ($t63) { break 5; }
} while (false);
$t64 = C482::f482($l0, 133);
$t65 = ($t64 === 0);
if ($t65) { break 2; }
$t66 = $l0 + 296; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$t67 = ((ord($__astroPHP_M[$t66])) !== 148);
if ($t67) { break 2; }
C457::f457($l0, $l1);
$l2 = 1;
break 10;
} while (false);
$t68 = (((($l12 & 0xFFFFFFFF)) & 255) === 27);
if ($t68) { break 6; }
} while (false);
C207::f207($l0, $l1);
$t69 = $l0 + 296; $t70 = $l10; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
$t71 = $l0 + 288; $t72 = $l9; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l0 + 548; $t74 = $l6; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
do {
$t75 = $l0 + 328; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l3 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l3 < $l4);
if ($t76) { break 1; }
$t77 = $l0 + 328; $t78 = $l4; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = ($l3 === $l4);
if ($t79) { break 1; }
$t80 = $l0 + 324; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l2 = ((unpack('V', $__astroPHP_M, $t80)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$t81 = $l4;
if ($t81) { continue 1; }
break;
}
} while (false);
do {
$t82 = $l8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ((unpack('V', $__astroPHP_M, $t82)[1]) === 0);
if ($t83) { break 1; }
C208::f208($l8);
} while (false);
$t84 = $l0 + 316; $t85 = $l7; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l0 + 312; $t87 = $l5; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$l2 = 0;
break 8;
} while (false);
C207::f207($l0, $l1);
$t88 = $l0 + 296; $t89 = $l10; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l0 + 288; $t91 = $l9; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
$t92 = $l0 + 548; $t93 = $l6; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
do {
$t94 = $l0 + 328; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l3 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ($l3 < $l4);
if ($t95) { break 1; }
$t96 = $l0 + 328; $t97 = $l4; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = ($l3 === $l4);
if ($t98) { break 1; }
$t99 = $l0 + 324; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l2 = ((unpack('V', $__astroPHP_M, $t99)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$t100 = $l4;
if ($t100) { continue 1; }
break;
}
} while (false);
$t101 = $l8; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = unpack('V', $__astroPHP_M, $t101)[1];
if ($t102) { break 5; }
break 6;
} while (false);
C207::f207($l0, $l1);
$t103 = $l0 + 296; $t104 = $l10; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
__st64($__astroPHP_M, $t103, $t104);
$t105 = $l0 + 288; $t106 = $l9; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
$t107 = $l0 + 548; $t108 = $l6; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
do {
$t109 = $l0 + 328; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l3 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = ($l3 < $l4);
if ($t110) { break 1; }
$t111 = $l0 + 328; $t112 = $l4; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = ($l3 === $l4);
if ($t113) { break 1; }
$t114 = $l0 + 324; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l2 = ((unpack('V', $__astroPHP_M, $t114)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$t115 = $l4;
if ($t115) { continue 1; }
break;
}
} while (false);
do {
$t116 = $l8; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = ((unpack('V', $__astroPHP_M, $t116)[1]) === 0);
if ($t117) { break 1; }
C208::f208($l8);
} while (false);
$t118 = $l0 + 316; $t119 = $l7; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l0 + 312; $t121 = $l5; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$l2 = 1;
break 6;
} while (false);
$l2 = 0;
break 5;
} while (false);
C1867::f1867(1078912, 40, 1080584);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C207::f207($l0, $l1);
$t122 = $l0 + 296; $t123 = $l10; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l0 + 288; $t125 = $l9; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l0 + 548; $t127 = $l6; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
do {
$t128 = $l0 + 328; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l3 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = ($l3 < $l4);
if ($t129) { break 1; }
$t130 = $l0 + 328; $t131 = $l4; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = ($l3 === $l4);
if ($t132) { break 1; }
$t133 = $l0 + 324; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l2 = ((unpack('V', $__astroPHP_M, $t133)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$t134 = $l4;
if ($t134) { continue 1; }
break;
}
} while (false);
$t135 = $l8; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = ((unpack('V', $__astroPHP_M, $t135)[1]) === 0);
if ($t136) { break 2; }
} while (false);
C208::f208($l8);
} while (false);
$t137 = $l0 + 316; $t138 = $l7; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l0 + 312; $t140 = $l5; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$l2 = 1;
} while (false);
$__astroPHP_G0 = ($l1 + 96) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
