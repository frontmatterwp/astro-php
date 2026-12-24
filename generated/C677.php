<?php
namespace AstroPHP\Internal\Generated;
final class C677 {
public static function f677($l0, $l1, $l2, $l3) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = ($__astroPHP_G0 - 208) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l15 = unpack('P', $__astroPHP_M, $t0)[1];
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l16 = unpack('P', $__astroPHP_M, $t1)[1];
$l5 = ($l16 & 0xFFFFFFFF);
$t2 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t2) { break 1; }
$t3 = C212::f212($l5);
$t4 = ($t3 === 0);
if ($t4) { break 2; }
} while (false);
$l6 = $l5 & 255;
$t5 = ($l6 === 88);
if ($t5) { break 1; }
$t6 = ($l6 === 5);
if ($t6) { break 1; }
$l6 = 0;
break 2;
} while (false);
C537::f537(($l4 + 176) & 0xFFFFFFFF, $l1);
$t7 = $l4 + 188; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l4 + 16; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l4 + 196; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l4 + 24; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l4 + 176; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l17 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = $l4 + 184; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l6 = unpack('V', $__astroPHP_M, $t14)[1];
} while (false);
$l6 = $l6;
$l17 = $l17;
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
do {
do {
do {
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l7 = ord($__astroPHP_M[$t15]);
$t16 = ($l7 !== 103);
if ($t16) { break 1; }
$t17 = $l6;
if ($t17) { break 2; }
} while (false);
$l8 = ($l4 + 132) & 0xFFFFFFFF;
$t18 = $l1 + 552; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ((ord($__astroPHP_M[$t18])) === 0);
if ($t19) { break 3; }
$t20 = (($l5 & 255) !== 72);
if ($t20) { break 3; }
do {
$t21 = (($l16 & 65536) === 0);
if ($t21) { break 1; }
$t22 = C474::f474(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$l7 = $t22;
do {
$t23 = $l1 + 328; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l1 + 320; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l5 !== (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t26 = $l1 + 324; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = (((unpack('V', $__astroPHP_M, $t26)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t28 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l1 + 328; $t30 = ($l5 + 1) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
do {
$t31 = $l1 + 296; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l5 = ord($__astroPHP_M[$t31]);
$t32 = ($l5 !== 109);
if ($t32) { break 1; }
$l7 = 1;
$l9 = 2;
break 5;
} while (false);
$l7 = 1;
$l9 = 2;
$t33 = ($l5 === 143);
if ($t33) { break 4; }
do {
do {
$t34 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t34) { break 1; }
$t35 = C212::f212($l5);
$t36 = ($t35 === 0);
if ($t36) { break 2; }
} while (false);
$t37 = ($l5 === 88);
if ($t37) { break 1; }
$t38 = ($l5 === 5);
if ($t38) { break 1; }
$l16 = $l17;
$l9 = $l6;
$l10 = 0;
$l11 = 2;
break 10;
} while (false);
C537::f537(($l4 + 32) & 0xFFFFFFFF, $l1);
do {
$t39 = ($l5 !== 40);
if ($t39) { break 1; }
$t40 = $l1 + 296; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$t41 = ((ord($__astroPHP_M[$t40])) !== 160);
if ($t41) { break 1; }
$l17 = $l17;
$l6 = $l6;
$l5 = 0;
break 9;
} while (false);
$t42 = $l4 + 44; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l4 + 16; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l4 + 52; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l4 + 24; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l4 + 40; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l5 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l4 + 32; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$l17 = unpack('P', $__astroPHP_M, $t49)[1];
do {
$t50 = $l1 + 296; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$l7 = ord($__astroPHP_M[$t50]);
$t51 = ($l7 !== 40);
if ($t51) { break 1; }
$l17 = $l17;
$l6 = $l5;
$l5 = 1;
break 9;
} while (false);
do {
$t52 = ($l7 === 103);
if ($t52) { break 1; }
$l16 = $l17;
$l9 = $l5;
$l10 = 1;
$l11 = 2;
break 10;
} while (false);
$t53 = ($l5 === 0);
if ($t53) { break 2; }
$t54 = $l4 + 184; $t55 = $l5; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l4 + 176; $t57 = $l17; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$l6 = ($l4 + 44) & 0xFFFFFFFF;
$t58 = $l6; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l4 + 188; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l6 + 8; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l4 + 196; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
C686::f686($l4, $l1, 1, ($l4 + 176) & 0xFFFFFFFF, $l2);
$l1 = 40;
$t64 = $l4 + 4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l6 = unpack('V', $__astroPHP_M, $t64)[1];
break 18;
} while (false);
$t65 = $l4 + 184; $t66 = $l6; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l4 + 176; $t68 = $l17; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l4 + 16; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l4 + 188; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l4 + 24; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = $l4 + 196; $t74 = unpack('P', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
C686::f686(($l4 + 8) & 0xFFFFFFFF, $l1, 0, ($l4 + 176) & 0xFFFFFFFF, $l2);
$l1 = 40;
$t75 = $l4 + 12; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l6 = unpack('V', $__astroPHP_M, $t75)[1];
break 17;
} while (false);
C1902::f1902(1080428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l16 = $l17;
$l9 = $l6;
$l10 = 0;
$l11 = 2;
do {
do {
do {
$t76 = (($l5 & 255) + 4294967249) & 0xFFFFFFFF;
if ($t76 === 0) { break 2; } elseif ($t76 === 1) { break 1; } else { break 9; }
} while (false);
$t77 = ($l7 !== 143);
if ($t77) { break 2; }
$l7 = 0;
$l9 = 1;
break 3;
} while (false);
do {
$t78 = (((($l7 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t78) { break 1; }
$t79 = C212::f212($l7);
$t80 = ($t79 === 0);
if ($t80) { break 4; }
} while (false);
do {
$t81 = (__s32($l7) > __s32(87));
if ($t81) { break 1; }
$t82 = ($l7 !== 5);
if ($t82) { break 5; }
break 4;
} while (false);
$t83 = ($l7 === 88);
if ($t83) { break 3; }
do {
$t84 = ($l7 === 143);
if ($t84) { break 1; }
$l16 = $l17;
$l9 = $l6;
$l10 = 0;
$l11 = 2;
$t85 = ($l7 !== 109);
if ($t85) { break 8; }
$t86 = C687::f687(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$l5 = $t86;
do {
$t87 = $l1 + 328; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l6 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l1 + 320; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ($l6 !== (unpack('V', $__astroPHP_M, $t88)[1]));
if ($t89) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t90 = $l1 + 324; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = (((unpack('V', $__astroPHP_M, $t90)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t92 = $l5; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l1 + 328; $t94 = ($l6 + 1) & 0xFFFFFFFF; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$l7 = 0;
$l9 = 0;
break 3;
} while (false);
$t95 = C687::f687(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$l5 = $t95;
do {
$t96 = $l1 + 328; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l6 = unpack('V', $__astroPHP_M, $t96)[1];
$t97 = $l1 + 320; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = ($l6 !== (unpack('V', $__astroPHP_M, $t97)[1]));
if ($t98) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t99 = $l1 + 324; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = (((unpack('V', $__astroPHP_M, $t99)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t101 = $l5; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1 + 328; $t103 = ($l6 + 1) & 0xFFFFFFFF; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$l7 = 0;
$l9 = 0;
break 2;
} while (false);
do {
do {
do {
$t104 = ($l7 === 109);
if ($t104) { break 1; }
do {
$t105 = (((($l7 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t105) { break 1; }
$t106 = C212::f212($l7);
$t107 = ($t106 === 0);
if ($t107) { break 3; }
} while (false);
$t108 = ($l7 === 5);
if ($t108) { break 3; }
$t109 = ($l7 === 88);
if ($t109) { break 3; }
$l16 = $l17;
$l9 = $l6;
$l10 = 0;
$l11 = 2;
break 9;
} while (false);
$t110 = C688::f688(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$l5 = $t110;
do {
$t111 = $l1 + 328; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l6 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = $l1 + 320; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = ($l6 !== (unpack('V', $__astroPHP_M, $t112)[1]));
if ($t113) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t114 = $l1 + 324; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = (((unpack('V', $__astroPHP_M, $t114)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t116 = $l5; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l1 + 328; $t118 = ($l6 + 1) & 0xFFFFFFFF; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$__astroPHP_M[$t117] = chr($t118 & 255); $__astroPHP_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroPHP_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroPHP_M[$t117 + 3] = chr(($t118 >> 24) & 255);
$l7 = 0;
$l9 = 1;
break 3;
} while (false);
$l16 = $l17;
$l9 = $l6;
$l10 = 0;
$l11 = 2;
$t119 = ($l7 + 4294967256) & 0xFFFFFFFF;
if ($t119 === 0) { break 7; } elseif ($t119 === 1) { break 1; } elseif ($t119 === 2) { break 1; } elseif ($t119 === 3) { break 1; } elseif ($t119 === 4) { break 1; } elseif ($t119 === 5) { break 1; } elseif ($t119 === 6) { break 1; } elseif ($t119 === 7) { break 1; } elseif ($t119 === 8) { break 1; } elseif ($t119 === 9) { break 1; } elseif ($t119 === 10) { break 7; } else { break 1; }
} while (false);
$l5 = ($l4 + 76) & 0xFFFFFFFF;
$t120 = C689::f689(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$l9 = $t120;
do {
$t121 = $l1 + 328; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$l7 = unpack('V', $__astroPHP_M, $t121)[1];
$t122 = $l1 + 320; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = ($l7 !== (unpack('V', $__astroPHP_M, $t122)[1]));
if ($t123) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t124 = $l1 + 324; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$t125 = (((unpack('V', $__astroPHP_M, $t124)[1]) + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t126 = $l9; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = $l1 + 328; $t128 = ($l7 + 1) & 0xFFFFFFFF; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
C537::f537(($l4 + 64) & 0xFFFFFFFF, $l1);
$t129 = $l5; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
$t130 = $l4 + 16; $t131 = unpack('P', $__astroPHP_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$t132 = $l5 + 8; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
$t133 = $l4 + 24; $t134 = unpack('P', $__astroPHP_M, $t132)[1]; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
$t135 = $l4 + 64; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
$l16 = unpack('P', $__astroPHP_M, $t135)[1];
$t136 = $l4 + 72; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l9 = unpack('V', $__astroPHP_M, $t136)[1];
$l10 = 0;
$l11 = 1;
break 6;
} while (false);
$l9 = $l9;
$l5 = $l7;
do {
$t137 = $l1 + 296; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$t138 = ((ord($__astroPHP_M[$t137])) === 160);
if ($t138) { break 1; }
$l10 = $l5;
$l11 = $l9;
break 7;
} while (false);
$l6 = 0;
$l5 = $l5;
$l7 = $l9;
break 13;
} while (false);
C537::f537(($l4 + 176) & 0xFFFFFFFF, $l1);
$t139 = $l1 + 296; if ($t139 < 0 || $t139 + 1 > $__astroPHP_N) __oob($t139);
$l5 = ord($__astroPHP_M[$t139]);
do {
do {
$t140 = ($l7 === 40);
if ($t140) { break 1; }
$t141 = (($l5 & 255) === 40);
if ($t141) { break 2; }
C149::f149($l1, 40);
break 2;
} while (false);
$l5 = $l5 & 255;
$t142 = ($l5 === 160);
if ($t142) { break 3; }
$t143 = ($l5 !== 40);
if ($t143) { break 2; }
} while (false);
$t144 = $l4 + 188; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
$t145 = $l4 + 16; $t146 = unpack('P', $__astroPHP_M, $t144)[1]; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
__st64($__astroPHP_M, $t145, $t146);
$t147 = $l4 + 196; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
$t148 = $l4 + 24; $t149 = unpack('P', $__astroPHP_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$l6 = 0;
$t150 = $l1 + 296; if ($t150 < 0 || $t150 + 1 > $__astroPHP_N) __oob($t150);
$t151 = ((ord($__astroPHP_M[$t150])) !== 160);
if ($t151) { break 7; }
$l6 = $l6;
$l5 = 0;
break 11;
} while (false);
$l16 = $l17;
$l9 = $l6;
$l10 = 0;
$l11 = 2;
break 3;
} while (false);
$l17 = $l17;
$l6 = $l6;
$l5 = 0;
} while (false);
$l5 = $l5;
$l6 = $l6;
$l17 = $l17;
$t152 = $l1 + 296; if ($t152 < 0 || $t152 + 1 > $__astroPHP_N) __oob($t152);
$t153 = ((ord($__astroPHP_M[$t152])) === 160);
if ($t153) { break 7; }
$l17 = $l17;
$l9 = $l6;
$l5 = $l5;
$l7 = 2;
break 5;
} while (false);
$l7 = $l11;
$l5 = $l10;
$l9 = $l9;
$l17 = $l16;
$t154 = $l1 + 296; if ($t154 < 0 || $t154 + 1 > $__astroPHP_N) __oob($t154);
$t155 = ((ord($__astroPHP_M[$t154])) === 160);
if ($t155) { break 2; }
$l10 = $l5;
$l11 = $l7;
$l17 = $l17;
$l9 = $l9;
$l5 = $l5;
$l7 = $l7;
$t156 = $l6;
if ($t156) { break 4; }
} while (false);
$t157 = $l4 + 104; $t158 = 0; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$l6 = $l10;
$l7 = $l11;
break 4;
} while (false);
do {
$t159 = ($l6 === 0);
if ($t159) { break 1; }
$l6 = $l5;
$l5 = $l7;
break 6;
} while (false);
$l6 = 0;
$l5 = $l5;
$l7 = $l7;
break 6;
} while (false);
$t160 = $l4 + 176; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
$l17 = unpack('P', $__astroPHP_M, $t160)[1];
$t161 = $l4 + 184; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$l9 = unpack('V', $__astroPHP_M, $t161)[1];
$l5 = $l6;
$l7 = 0;
} while (false);
$t162 = $l4 + 104; $t163 = $l9; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l4 + 96; $t165 = $l17; if ($t164 < 0 || $t164 + 8 > $__astroPHP_N) __oob($t164);
__st64($__astroPHP_M, $t164, $t165);
$t166 = $l4 + 16; if ($t166 < 0 || $t166 + 8 > $__astroPHP_N) __oob($t166);
$t167 = $l4 + 108; $t168 = unpack('P', $__astroPHP_M, $t166)[1]; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
__st64($__astroPHP_M, $t167, $t168);
$t169 = $l4 + 24; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
$t170 = $l4 + 116; $t171 = unpack('P', $__astroPHP_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroPHP_N) __oob($t170);
__st64($__astroPHP_M, $t170, $t171);
$l6 = $l5;
$l7 = $l7;
} while (false);
$l5 = $l6;
C690::f690(($l4 + 128) & 0xFFFFFFFF, $l1, ($l4 + 96) & 0xFFFFFFFF, $l5);
$t172 = $l4 + 128; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l6 = unpack('V', $__astroPHP_M, $t172)[1];
$l5 = $l5;
$l7 = $l7;
break 3;
} while (false);
do {
$t173 = ($l6 === 0);
if ($t173) { break 1; }
$t174 = $l4 + 184; $t175 = $l6; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l4 + 16; if ($t176 < 0 || $t176 + 8 > $__astroPHP_N) __oob($t176);
$t177 = $l4 + 188; $t178 = unpack('P', $__astroPHP_M, $t176)[1]; if ($t177 < 0 || $t177 + 8 > $__astroPHP_N) __oob($t177);
__st64($__astroPHP_M, $t177, $t178);
$t179 = $l4 + 24; if ($t179 < 0 || $t179 + 8 > $__astroPHP_N) __oob($t179);
$t180 = $l4 + 196; $t181 = unpack('P', $__astroPHP_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroPHP_N) __oob($t180);
__st64($__astroPHP_M, $t180, $t181);
$t182 = $l4 + 176; $t183 = $l17; if ($t182 < 0 || $t182 + 8 > $__astroPHP_N) __oob($t182);
__st64($__astroPHP_M, $t182, $t183);
$t184 = $l1 + 544; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$l6 = unpack('V', $__astroPHP_M, $t184)[1];
$t185 = $l4 + 180; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$t186 = C490::f490($l6, ($l17 & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t185)[1], ($l4 + 176) & 0xFFFFFFFF);
C253::f253(($l4 + 144) & 0xFFFFFFFF, $l6, $t186);
$t187 = $l4 + 148; if ($t187 < 0 || $t187 + 8 > $__astroPHP_N) __oob($t187);
$t188 = $l8; $t189 = unpack('P', $__astroPHP_M, $t187)[1]; if ($t188 < 0 || $t188 + 8 > $__astroPHP_N) __oob($t188);
__st64($__astroPHP_M, $t188, $t189);
$t190 = $l4 + 156; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$t191 = $l8 + 8; $t192 = unpack('V', $__astroPHP_M, $t190)[1]; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255); $__astroPHP_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroPHP_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroPHP_M[$t191 + 3] = chr(($t192 >> 24) & 255);
$t193 = $l4 + 144; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$l6 = unpack('V', $__astroPHP_M, $t193)[1];
$l5 = $l5;
$l7 = 2;
break 3;
} while (false);
C1867::f1867(1078912, 40, 1080444);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l5;
$l5 = $l6;
do {
$t194 = $l1 + 296; if ($t194 < 0 || $t194 + 1 > $__astroPHP_N) __oob($t194);
$t195 = ((ord($__astroPHP_M[$t194])) === 40);
if ($t195) { break 1; }
C149::f149($l1, 40);
} while (false);
$l6 = 0;
$l5 = $l5;
$l7 = $l7;
} while (false);
$l9 = $l7;
$l10 = $l5;
$l11 = $l6;
C235::f235(($l4 + 144) & 0xFFFFFFFF, $l1);
C669::f669(($l4 + 176) & 0xFFFFFFFF, $l1);
C480::f480($l1);
$t196 = $l1 + 544; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$l5 = unpack('V', $__astroPHP_M, $t196)[1];
$t197 = $l1 + 548; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$l12 = unpack('V', $__astroPHP_M, $t197)[1];
$l6 = 0;
do {
do {
do {
$t198 = $l4 + 204; if ($t198 < 0 || $t198 + 1 > $__astroPHP_N) __oob($t198);
$t199 = ((ord($__astroPHP_M[$t198])) === 2);
if ($t199) { break 1; }
do {
do {
$t200 = $l5 + 8; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$l7 = unpack('V', $__astroPHP_M, $t200)[1];
$t201 = $l7 + 16; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$l13 = unpack('V', $__astroPHP_M, $t201)[1];
$t202 = ($l13 >= 32);
if ($t202) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l13 = (($l13 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t203 = $l7; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$t204 = ($l13 < (unpack('V', $__astroPHP_M, $t203)[1]));
if ($t204) { break 1; }
$t205 = $l7 + 16; $t206 = $l13; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$l6 = $l13;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t207 = $l7;
if ($t207) { break 1; }
$t208 = C1786::f1786($l5, 4, 32);
$l6 = $t208;
} while (false);
$l6 = $l6;
$t209 = ($l6 === 0);
if ($t209) { break 2; }
$t210 = $l4 + 200; if ($t210 < 0 || $t210 + 8 > $__astroPHP_N) __oob($t210);
$t211 = $l6 + 24; $t212 = unpack('P', $__astroPHP_M, $t210)[1]; if ($t211 < 0 || $t211 + 8 > $__astroPHP_N) __oob($t211);
__st64($__astroPHP_M, $t211, $t212);
$t213 = $l4 + 192; if ($t213 < 0 || $t213 + 8 > $__astroPHP_N) __oob($t213);
$t214 = $l6 + 16; $t215 = unpack('P', $__astroPHP_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroPHP_N) __oob($t214);
__st64($__astroPHP_M, $t214, $t215);
$t216 = $l4 + 184; if ($t216 < 0 || $t216 + 8 > $__astroPHP_N) __oob($t216);
$t217 = $l6 + 8; $t218 = unpack('P', $__astroPHP_M, $t216)[1]; if ($t217 < 0 || $t217 + 8 > $__astroPHP_N) __oob($t217);
__st64($__astroPHP_M, $t217, $t218);
$t219 = $l4 + 176; if ($t219 < 0 || $t219 + 8 > $__astroPHP_N) __oob($t219);
$t220 = $l6; $t221 = unpack('P', $__astroPHP_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
__st64($__astroPHP_M, $t220, $t221);
$l6 = $l6;
} while (false);
$l13 = $l6;
do {
do {
$t222 = $l5 + 8; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$l7 = unpack('V', $__astroPHP_M, $t222)[1];
$t223 = $l7 + 16; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$l14 = unpack('V', $__astroPHP_M, $t223)[1];
$t224 = ($l14 >= 68);
if ($t224) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l14 = (($l14 + 4294967228) & 0xFFFFFFFF) & 4294967292;
$t225 = $l7; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$t226 = ($l14 < (unpack('V', $__astroPHP_M, $t225)[1]));
if ($t226) { break 1; }
$t227 = $l7 + 16; $t228 = $l14; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$l6 = $l14;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t229 = $l7;
if ($t229) { break 1; }
$t230 = C1786::f1786($l5, 4, 68);
$l6 = $t230;
} while (false);
$l6 = $l6;
$t231 = ($l6 === 0);
if ($t231) { break 1; }
$t232 = $l6 + 8; $t233 = $l11; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = $l6 + 4; $t235 = $l12; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255); $__astroPHP_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroPHP_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroPHP_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$t236 = $l6; $t237 = $l2; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$__astroPHP_M[$t236] = chr($t237 & 255); $__astroPHP_M[$t236 + 1] = chr(($t237 >> 8) & 255); $__astroPHP_M[$t236 + 2] = chr(($t237 >> 16) & 255); $__astroPHP_M[$t236 + 3] = chr(($t237 >> 24) & 255);
$t238 = $l8; if ($t238 < 0 || $t238 + 8 > $__astroPHP_N) __oob($t238);
$t239 = $l6 + 12; $t240 = unpack('P', $__astroPHP_M, $t238)[1]; if ($t239 < 0 || $t239 + 8 > $__astroPHP_N) __oob($t239);
__st64($__astroPHP_M, $t239, $t240);
$t241 = $l8 + 8; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$t242 = $l6 + 20; $t243 = unpack('V', $__astroPHP_M, $t241)[1]; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$__astroPHP_M[$t242] = chr($t243 & 255); $__astroPHP_M[$t242 + 1] = chr(($t243 >> 8) & 255); $__astroPHP_M[$t242 + 2] = chr(($t243 >> 16) & 255); $__astroPHP_M[$t242 + 3] = chr(($t243 >> 24) & 255);
$t244 = $l6 + 65; $t245 = $l10; if ($t244 < 0 || $t244 + 1 > $__astroPHP_N) __oob($t244);
$__astroPHP_M[$t244] = chr($t245 & 255);
$t246 = $l6 + 64; $t247 = $l9; if ($t246 < 0 || $t246 + 1 > $__astroPHP_N) __oob($t246);
$__astroPHP_M[$t246] = chr($t247 & 255);
$t248 = $l6 + 60; $t249 = 4294967295; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$__astroPHP_M[$t248] = chr($t249 & 255); $__astroPHP_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroPHP_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroPHP_M[$t248 + 3] = chr(($t249 >> 24) & 255);
$t250 = $l6 + 56; $t251 = $l13; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$__astroPHP_M[$t250] = chr($t251 & 255); $__astroPHP_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroPHP_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroPHP_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l4 + 144; if ($t252 < 0 || $t252 + 8 > $__astroPHP_N) __oob($t252);
$t253 = $l6 + 24; $t254 = unpack('P', $__astroPHP_M, $t252)[1]; if ($t253 < 0 || $t253 + 8 > $__astroPHP_N) __oob($t253);
__st64($__astroPHP_M, $t253, $t254);
$t255 = $l4 + 152; if ($t255 < 0 || $t255 + 8 > $__astroPHP_N) __oob($t255);
$t256 = $l6 + 32; $t257 = unpack('P', $__astroPHP_M, $t255)[1]; if ($t256 < 0 || $t256 + 8 > $__astroPHP_N) __oob($t256);
__st64($__astroPHP_M, $t256, $t257);
$t258 = $l4 + 160; if ($t258 < 0 || $t258 + 8 > $__astroPHP_N) __oob($t258);
$t259 = $l6 + 40; $t260 = unpack('P', $__astroPHP_M, $t258)[1]; if ($t259 < 0 || $t259 + 8 > $__astroPHP_N) __oob($t259);
__st64($__astroPHP_M, $t259, $t260);
$t261 = $l4 + 168; if ($t261 < 0 || $t261 + 8 > $__astroPHP_N) __oob($t261);
$t262 = $l6 + 48; $t263 = unpack('P', $__astroPHP_M, $t261)[1]; if ($t262 < 0 || $t262 + 8 > $__astroPHP_N) __oob($t262);
__st64($__astroPHP_M, $t262, $t263);
$t264 = ($l3 === 0);
if ($t264) { break 2; }
C442::f442(($l1 + 360) & 0xFFFFFFFF, $l6);
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 64;
$l6 = $l6;
} while (false);
$t265 = $l0 + 4; $t266 = $l6; if ($t265 < 0 || $t265 + 4 > $__astroPHP_N) __oob($t265);
$__astroPHP_M[$t265] = chr($t266 & 255); $__astroPHP_M[$t265 + 1] = chr(($t266 >> 8) & 255); $__astroPHP_M[$t265 + 2] = chr(($t266 >> 16) & 255); $__astroPHP_M[$t265 + 3] = chr(($t266 >> 24) & 255);
$t267 = $l0; $t268 = $l1; if ($t267 < 0 || $t267 + 1 > $__astroPHP_N) __oob($t267);
$__astroPHP_M[$t267] = chr($t268 & 255);
$__astroPHP_G0 = ($l4 + 208) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
