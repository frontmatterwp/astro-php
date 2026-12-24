<?php
namespace AstroPHP\Internal\Generated;
final class C464 {
public static function f464($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l1 + 52; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ((($l2 - $l3) & 0xFFFFFFFF) >= 2);
if ($t2) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t3 = $l3; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$l5 = (ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8));
$l4 = 1;
} while (false);
do {
$t4 = ((((($l5 << (8 & 31)) & 0xFFFFFFFF) | $l4) & 16776961) === 2171649);
if ($t4) { break 1; }
$t5 = $l1 + 206; $t6 = 0; if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t7 = $l1 + 56; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ((($l2 - $l3) & 0xFFFFFFFF) > 1);
if ($t8) { break 1; }
$t9 = C462::f462($l1);
$l5 = $t9;
break 3;
} while (false);
$t10 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l3 = ($l3 + ((int)(((ord($__astroPHP_M[$t10])) === 32)))) & 0xFFFFFFFF;
$t11 = $l1 + 56; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l5 = ord($__astroPHP_M[$t13]);
$t14 = $l1 + 48; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 64; $t16 = ($l3 - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = (($l5 << (2 & 31)) & 0xFFFFFFFF) + 1098112; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (__indirect(unpack('V', $__astroPHP_M, $t17)[1], 'I32->I32'))($l1);
$l3 = $t18;
$l5 = $l3;
$t19 = (($l3 & 255) === 2);
if ($t19) { continue 1; }
break;
}
} while (false);
$l3 = $l5;
$t20 = $l1 + 208; $t21 = $l3; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255);
$t22 = $l1 + 72; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$l6 = ((unpack('P', $__astroPHP_M, $t22)[1]) & -256) | ($l3 & 255);
$t23 = $l1 + 72; $t24 = $l6; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l0 + 8; $t26 = $l6; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l1 + 56; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 48; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 64; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l7 = unpack('P', $__astroPHP_M, $t29)[1];
$l6 = (((((unpack('V', $__astroPHP_M, $t27)[1]) - (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l7 & 4294967295);
$t30 = $l1 + 64; $t31 = $l6; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l0; $t33 = $l6; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
do {
$t34 = $l1 + 200; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l1 + 184; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l4 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l3 >= $l4);
if ($t36) { break 1; }
$l0 = ($l7 & 0xFFFFFFFF);
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l4 << (4 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t37 = $l1 + 180; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l3 = ((($l3 + (unpack('V', $__astroPHP_M, $t37)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t38 = $l3; $t39 = $l0; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = (($l3 + 5) & 0xFFFFFFFF); $t41 = 0; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$l2 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l2;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t42 = $l2;
if ($t42) { continue 1; }
break;
}
$t43 = $l1 + 200; $t44 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
} while (false);
$t45 = $l1 + 72; $t46 = 0; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l1 + 64; $t48 = 0; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l1 + 204; $t50 = 0; if ($t49 < 0 || $t49 + 2 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255);
return;
} while (false);
$t51 = $l1 + 56; $t52 = ($l3 + 2) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$l4 = ($l1 + 48) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = 4294967295;
do {
$t53 = $l1 + 56; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l3 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l1 + 52; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l2 = (int)(($l3 === (unpack('V', $__astroPHP_M, $t54)[1])));
$t55 = $l2;
if ($t55) { break 1; }
do {
$t56 = $l3; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$l5 = __s8_32(ord($__astroPHP_M[$t56]));
$t57 = (__s32($l5) > __s32(4294967295));
if ($t57) { break 1; }
$t58 = C296::f296($l4);
$l5 = $t58;
break 2;
} while (false);
$l5 = $l5;
} while (false);
$l5 = $l5;
$t59 = ($l5 === 4294967295);
if ($t59) { break 2; }
$t60 = C1733::f1733($l5);
$t61 = $t60;
if ($t61) { break 2; }
do {
$t62 = $l2;
if ($t62) { break 1; }
do {
$t63 = $l3; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$t64 = (__s32((__s8_32(ord($__astroPHP_M[$t63])))) > __s32(4294967295));
if ($t64) { break 1; }
$t65 = C297::f297($l4);
continue 3;
} while (false);
$t66 = $l1 + 56; $t67 = ($l3 + 1) & 0xFFFFFFFF; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
continue 2;
} while (false);
break;
}
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t68 = $l1 + 208; $t69 = 3; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$t70 = $l1 + 72; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$l6 = ((unpack('P', $__astroPHP_M, $t70)[1]) & -256) | 3;
$t71 = $l1 + 72; $t72 = $l6; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
$t73 = $l0 + 8; $t74 = $l6; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l1 + 56; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = $l1 + 48; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = $l1 + 64; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$l7 = unpack('P', $__astroPHP_M, $t77)[1];
$l6 = (((((unpack('V', $__astroPHP_M, $t75)[1]) - (unpack('V', $__astroPHP_M, $t76)[1])) & 0xFFFFFFFF)) << (32 & 63)) | ($l7 & 4294967295);
$t78 = $l1 + 64; $t79 = $l6; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l0; $t81 = $l6; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
do {
$t82 = $l1 + 200; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l3 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l1 + 184; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l4 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l3 >= $l4);
if ($t84) { break 1; }
$l0 = ($l7 & 0xFFFFFFFF);
$l3 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$l5 = ((($l4 << (4 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$t85 = $l1 + 180; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l3 = ((($l3 + (unpack('V', $__astroPHP_M, $t85)[1])) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t86 = $l3; $t87 = $l0; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = (($l3 + 5) & 0xFFFFFFFF); $t89 = 0; if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255);
$l2 = ($l5 + 4294967280) & 0xFFFFFFFF;
$l5 = $l2;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$t90 = $l2;
if ($t90) { continue 1; }
break;
}
$t91 = $l1 + 200; $t92 = $l4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
$t93 = $l1 + 72; $t94 = 0; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l1 + 64; $t96 = 0; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$t97 = $l1 + 204; $t98 = 0; if ($t97 < 0 || $t97 + 2 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
