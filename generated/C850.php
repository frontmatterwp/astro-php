<?php
namespace AstroPHP\Internal\Generated;
final class C850 {
public static function f850($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l4 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 123);
if ($t4) { break 2; }
} while (false);
C844::f844(($l3 + 16) & 0xFFFFFFFF, $l0);
do {
$t5 = $l3 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (unpack('V', $__astroPHP_M, $t5)[1]) & 1;
if ($t6) { break 1; }
$l5 = 4294967295;
break 4;
} while (false);
do {
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$l6 = ((((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l4;
$t8 = ($l6 === 4294967295);
if ($t8) { break 1; }
$l5 = 0;
$l4 = $l6;
break 4;
} while (false);
$l6 = $l4;
do {
$t9 = ($l4 <= 56319);
if ($t9) { break 1; }
$l5 = 2;
$l4 = $l6;
break 4;
} while (false);
$t10 = $l0 + 52; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l5 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ((((unpack('V', $__astroPHP_M, $t10)[1]) - $l5) & 0xFFFFFFFF) < 2);
if ($t12) { break 2; }
$t13 = $l5; if ($t13 < 0 || $t13 + 2 > $__astroPHP_N) __oob($t13);
$t14 = (((ord($__astroPHP_M[$t13]) | (ord($__astroPHP_M[$t13 + 1]) << 8))) !== 30044);
if ($t14) { break 2; }
$t15 = $l0 + 56; $t16 = ($l5 + 2) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
C844::f844(($l3 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t17 = $l3 + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) !== 1);
if ($t18) { break 1; }
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l7 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = (($l7 & 4294966272) === 56320);
if ($t20) { break 2; }
} while (false);
$t21 = $l0 + 56; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l5 = 2;
$l4 = $l6;
break 4;
} while (false);
$l5 = 1;
$l4 = ((((($l4 << (10 & 31)) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
break 3;
} while (false);
do {
do {
$t23 = $l4; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (__s32((__s8_32(ord($__astroPHP_M[$t23])))) > __s32(4294967295));
if ($t24) { break 1; }
$t25 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t26 = $l0 + 56; $t27 = ($l4 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
do {
do {
$t28 = $l0 + 56; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l0 + 52; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l8 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l6 === $l8);
if ($t30) { break 1; }
$t31 = $l6; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l7 = ord($__astroPHP_M[$t31]);
$l4 = ($l7 + 4294967248) & 0xFFFFFFFF;
$l5 = $l4;
do {
$t32 = (($l4 & 255) < 10);
if ($t32) { break 1; }
$l5 = 4294967295;
$l7 = $l7 | 32;
$t33 = (((($l7 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t33) { break 3; }
$l5 = ($l7 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t34 = $l0 + 56; $t35 = $l6; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$l4 = $l5 & 255;
do {
do {
$t36 = ($l6 !== $l8);
if ($t36) { break 1; }
$l7 = $l4;
break 2;
} while (false);
$l4 = $l4;
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l7 = $l6;
$t37 = $l7; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l9 = ord($__astroPHP_M[$t37]);
$l6 = ($l9 + 4294967248) & 0xFFFFFFFF;
$l5 = $l6;
do {
$t38 = (($l6 & 255) < 10);
if ($t38) { break 1; }
do {
$l5 = $l9 | 32;
$t39 = (((($l5 + 4294967199) & 0xFFFFFFFF) & 255) <= 5);
if ($t39) { break 1; }
$l7 = $l4;
break 4;
} while (false);
$l5 = ($l5 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l6 = $l5;
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$t40 = $l0 + 56; $t41 = $l5; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = ($l4 > 69631);
if ($t42) { break 3; }
$l7 = (($l4 << (4 & 31)) & 0xFFFFFFFF) | ($l6 & 255);
$l4 = $l7;
$l6 = $l5;
$l7 = $l7;
$t43 = ($l5 !== $l8);
if ($t43) { continue 1; }
break;
}
} while (false);
$l5 = $l7;
$l4 = $l5;
$l5 = ((((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 2 : 0;
break 2;
} while (false);
$l5 = 4294967295;
} while (false);
$l7 = $l4;
do {
$l9 = $l5;
$t44 = ($l9 === 4294967295);
if ($t44) { break 1; }
$t45 = $l0 + 56; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l6 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l6 === $l8);
if ($t46) { break 1; }
$l5 = 4294967295;
$t47 = $l6; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$t48 = ((ord($__astroPHP_M[$t47])) !== 125);
if ($t48) { break 3; }
$t49 = $l0 + 56; $t50 = ($l6 + 1) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l5 = $l9;
$l4 = $l7;
break 3;
} while (false);
$l5 = 4294967295;
break 2;
} while (false);
$l5 = 2;
$l4 = $l6;
} while (false);
$l4 = $l4;
do {
do {
do {
do {
do {
do {
$t51 = ($l5 + 1) & 0xFFFFFFFF;
if ($t51 === 0) { break 1; } elseif ($t51 === 1) { break 2; } elseif ($t51 === 2) { break 3; } elseif ($t51 === 3) { break 4; } else { break 1; }
} while (false);
$t52 = $l2; $t53 = 0; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
break 5;
} while (false);
$t54 = ($l4 !== 65533);
if ($t54) { break 3; }
$t55 = $l0 + 75; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$t56 = (((ord($__astroPHP_M[$t55])) & 1) === 0);
if ($t56) { break 3; }
do {
$t57 = $l1 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ((((unpack('V', $__astroPHP_M, $t57)[1]) - (unpack('V', $__astroPHP_M, $t58)[1])) & 0xFFFFFFFF) > 6);
if ($t59) { break 1; }
C1785::f1785($l1, 7);
} while (false);
$t60 = $l1 + 4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l0 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = 0 + 1081682; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l0 + 3; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = 0 + 1081679; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l0; $t66 = unpack('V', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l1 + 4; $t69 = ((unpack('V', $__astroPHP_M, $t67)[1]) + 7) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
break 4;
} while (false);
do {
$t70 = ($l4 < 128);
if ($t70) { break 1; }
$t71 = $l3 + 28; $t72 = 0; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$l0 = (($l4 < 2048)) ? 2 : ((($l4 < 65536)) ? 3 : 4);
$l5 = ($l4 & 63) | 4294967168;
$l6 = $l4 >> (6 & 31);
do {
do {
$t73 = ($l4 > 2047);
if ($t73) { break 1; }
$t74 = $l3 + 29; $t75 = $l5; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l3 + 28; $t77 = $l6 | 192; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
break 2;
} while (false);
$l7 = $l4 >> (12 & 31);
$l6 = ($l6 & 63) | 4294967168;
do {
$t78 = ($l4 > 65535);
if ($t78) { break 1; }
$t79 = $l3 + 30; $t80 = $l5; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255);
$t81 = $l3 + 29; $t82 = $l6; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$t83 = $l3 + 28; $t84 = $l7 | 224; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255);
break 2;
} while (false);
$t85 = $l3 + 31; $t86 = $l5; if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255);
$t87 = $l3 + 30; $t88 = $l6; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255);
$t89 = $l3 + 29; $t90 = ($l7 & 63) | 4294967168; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$t91 = $l3 + 28; $t92 = ($l4 >> (18 & 31)) | 4294967280; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255);
} while (false);
do {
$t93 = $l1 + 8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l1 + 4; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = ((((unpack('V', $__astroPHP_M, $t93)[1]) - (unpack('V', $__astroPHP_M, $t94)[1])) & 0xFFFFFFFF) >= $l0);
if ($t95) { break 1; }
C1785::f1785($l1, $l0);
} while (false);
do {
$t96 = ($l0 === 0);
if ($t96) { break 1; }
$t97 = $l1 + 4; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t97)[1], ($l3 + 28) & 0xFFFFFFFF, $l0);
} while (false);
$t98 = $l1 + 4; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l1 + 4; $t100 = ((unpack('V', $__astroPHP_M, $t98)[1]) + $l0) & 0xFFFFFFFF; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
break 4;
} while (false);
do {
$t101 = $l1 + 4; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = $l1 + 8; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ((unpack('V', $__astroPHP_M, $t101)[1]) !== (unpack('V', $__astroPHP_M, $t102)[1]));
if ($t103) { break 1; }
C1788::f1788($l1);
} while (false);
$t104 = $l1 + 4; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = (unpack('V', $__astroPHP_M, $t104)[1]); $t106 = $l4; if ($t105 < 0 || $t105 + 1 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255);
$t107 = $l1 + 4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = $l1 + 4; $t109 = ((unpack('V', $__astroPHP_M, $t107)[1]) + 1) & 0xFFFFFFFF; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
break 3;
} while (false);
C849::f849($l0, $l4, $l1);
break 2;
} while (false);
do {
$t110 = ($l4 < 128);
if ($t110) { break 1; }
$t111 = $l3 + 28; $t112 = 0; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$l0 = (($l4 < 2048)) ? 2 : ((($l4 < 65536)) ? 3 : 4);
$l5 = ($l4 & 63) | 4294967168;
$l6 = $l4 >> (6 & 31);
do {
do {
$t113 = ($l4 > 2047);
if ($t113) { break 1; }
$t114 = $l3 + 29; $t115 = $l5; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255);
$t116 = $l3 + 28; $t117 = $l6 | 192; if ($t116 < 0 || $t116 + 1 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255);
break 2;
} while (false);
$l7 = $l4 >> (12 & 31);
$l6 = ($l6 & 63) | 4294967168;
do {
$t118 = ($l4 > 65535);
if ($t118) { break 1; }
$t119 = $l3 + 30; $t120 = $l5; if ($t119 < 0 || $t119 + 1 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255);
$t121 = $l3 + 29; $t122 = $l6; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255);
$t123 = $l3 + 28; $t124 = $l7 | 224; if ($t123 < 0 || $t123 + 1 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255);
break 2;
} while (false);
$t125 = $l3 + 31; $t126 = $l5; if ($t125 < 0 || $t125 + 1 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255);
$t127 = $l3 + 30; $t128 = $l6; if ($t127 < 0 || $t127 + 1 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255);
$t129 = $l3 + 29; $t130 = ($l7 & 63) | 4294967168; if ($t129 < 0 || $t129 + 1 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255);
$t131 = $l3 + 28; $t132 = ($l4 >> (18 & 31)) | 4294967280; if ($t131 < 0 || $t131 + 1 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255);
} while (false);
do {
$t133 = $l1 + 8; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = $l1 + 4; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$t135 = ((((unpack('V', $__astroPHP_M, $t133)[1]) - (unpack('V', $__astroPHP_M, $t134)[1])) & 0xFFFFFFFF) >= $l0);
if ($t135) { break 1; }
C1785::f1785($l1, $l0);
} while (false);
do {
$t136 = ($l0 === 0);
if ($t136) { break 1; }
$t137 = $l1 + 4; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t137)[1], ($l3 + 28) & 0xFFFFFFFF, $l0);
} while (false);
$t138 = $l1 + 4; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$t139 = $l1 + 4; $t140 = ((unpack('V', $__astroPHP_M, $t138)[1]) + $l0) & 0xFFFFFFFF; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
break 2;
} while (false);
do {
$t141 = $l1 + 4; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$t142 = $l1 + 8; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$t143 = ((unpack('V', $__astroPHP_M, $t141)[1]) !== (unpack('V', $__astroPHP_M, $t142)[1]));
if ($t143) { break 1; }
C1788::f1788($l1);
} while (false);
$t144 = $l1 + 4; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$t145 = (unpack('V', $__astroPHP_M, $t144)[1]); $t146 = $l4; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255);
$t147 = $l1 + 4; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = $l1 + 4; $t149 = ((unpack('V', $__astroPHP_M, $t147)[1]) + 1) & 0xFFFFFFFF; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
