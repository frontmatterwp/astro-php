<?php
namespace AstroPHP\Internal\Generated;
final class C164 {
public static function f164($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l7 = ($__astroPHP_G0 - 224) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l7 + 32; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l7 + 24; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l7 + 36; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
do {
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l8 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l7 + 32; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l7 + 24; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
$t18 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l9 = ord($__astroPHP_M[$t18]);
C165::f165(($l7 + 128) & 0xFFFFFFFF, $l1, 1, $l9);
$t19 = $l7 + 212; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) === 2);
if ($t20) { break 2; }
__copy($__astroPHP_M, ($l7 + 40) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, 88);
$t21 = C166::f166(($l7 + 24) & 0xFFFFFFFF, 0, 1);
$l8 = $t21 & 255;
$t22 = ($l8 !== 2);
if ($t22) { break 3; }
$t23 = $l7 + 24; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l7 + 28; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l8 = unpack('V', $__astroPHP_M, $t24)[1];
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t23)[1]) + (__mul32($l8, 88))) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF, 88);
$t25 = $l7 + 28; $t26 = ($l8 + 1) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
do {
$t27 = $l1 + 296; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$l8 = ((unpack('P', $__astroPHP_M, $t27)[1]) & 0xFFFFFFFF);
$t28 = (($l2 & 255) === ($l8 & 255));
if ($t28) { break 1; }
$t29 = (($l8 & 255) < 2);
if ($t29) { break 1; }
$t30 = $l1 + 312; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = unpack('V', $__astroPHP_M, $t30)[1];
if ($t31) { break 1; }
$l10 = (int)((((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86));
$l8 = $l8;
$t32 = $l1 + 288; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l12 = unpack('P', $__astroPHP_M, $t32)[1];
$l6 = ($l12 & 0xFFFFFFFF);
$l11 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l6 = $l6;
do {
$l8 = $l8;
$t33 = (($l3 & 255) === ($l8 & 255));
if ($t33) { break 1; }
C154::f154(($l7 + 16) & 0xFFFFFFFF, $l2);
C154::f154(($l7 + 8) & 0xFFFFFFFF, $l3);
C154::f154($l7, $l8);
$t34 = $l7 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l7 + 20; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l7 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l7 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l7 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = C163::f163(unpack('V', $__astroPHP_M, $t34)[1], unpack('V', $__astroPHP_M, $t35)[1], unpack('V', $__astroPHP_M, $t36)[1], unpack('V', $__astroPHP_M, $t37)[1], unpack('V', $__astroPHP_M, $t38)[1], unpack('V', $__astroPHP_M, $t39)[1], $l6, $l11, $l4, $l5);
C144::f144($l1, $t40);
$t41 = $l7 + 32; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0 + 8; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l7 + 24; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l0; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$l2 = 16;
$l1 = 0;
break 5;
} while (false);
do {
$t47 = $l10;
if ($t47) { break 1; }
$t48 = $l1 + 298; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = (((ord($__astroPHP_M[$t48])) & 1) === 0);
if ($t49) { break 1; }
C150::f150($l1, $l6, $l11);
} while (false);
$t50 = $l1 + 292; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 548; $t52 = unpack('V', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C151::f151(($l7 + 128) & 0xFFFFFFFF, $l1);
$t53 = $l7 + 128; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l12 = unpack('P', $__astroPHP_M, $t53)[1];
$t54 = $l7 + 136; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l13 = unpack('P', $__astroPHP_M, $t54)[1];
$t55 = $l1 + 296; $t56 = $l13; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l1 + 288; $t58 = $l12; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$l8 = $l2 & 255;
$t59 = ($l8 === ((($l13 & 0xFFFFFFFF)) & 255));
if ($t59) { break 3; }
C165::f165(($l7 + 128) & 0xFFFFFFFF, $l1, 1, $l9);
$t60 = $l7 + 212; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$t61 = ((ord($__astroPHP_M[$t60])) === 2);
if ($t61) { break 7; }
__copy($__astroPHP_M, ($l7 + 40) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, 88);
do {
$t62 = $l7 + 28; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l7 + 32; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l6 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = ((unpack('V', $__astroPHP_M, $t62)[1]) !== $l6);
if ($t64) { break 1; }
$t65 = C166::f166(($l7 + 24) & 0xFFFFFFFF, $l6, 1);
$l6 = $t65 & 255;
$t66 = ($l6 !== 2);
if ($t66) { break 9; }
} while (false);
$t67 = $l7 + 24; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l7 + 28; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l6 = unpack('V', $__astroPHP_M, $t68)[1];
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t67)[1]) + (__mul32($l6, 88))) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF, 88);
$t69 = $l7 + 28; $t70 = ($l6 + 1) & 0xFFFFFFFF; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l1 + 296; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l11 = unpack('V', $__astroPHP_M, $t71)[1];
$l6 = $l11 & 255;
$t72 = ($l8 === $l6);
if ($t72) { break 2; }
$t73 = ($l6 < 2);
if ($t73) { break 2; }
$l8 = $l11;
$t74 = $l1 + 288; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$l12 = unpack('P', $__astroPHP_M, $t74)[1];
$l6 = ($l12 & 0xFFFFFFFF);
$l11 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$t75 = $l1 + 312; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ((unpack('V', $__astroPHP_M, $t75)[1]) === 0);
if ($t76) { continue 1; }
break;
}
} while (false);
$t77 = $l7 + 32; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l0 + 8; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l7 + 24; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l0; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
$t83 = $l7 + 24; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
$t84 = $l0; $t85 = unpack('P', $__astroPHP_M, $t83)[1]; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
__st64($__astroPHP_M, $t84, $t85);
$t86 = $l7 + 32; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = $l0 + 8; $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l0 + 16; $t90 = 1; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$l2 = 20;
$t91 = $l1 + 548; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l1 = ((unpack('V', $__astroPHP_M, $t91)[1]) + 4294967295) & 0xFFFFFFFF;
} while (false);
$t92 = (($l0 + $l2) & 0xFFFFFFFF); $t93 = $l1; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$__astroPHP_G0 = ($l7 + 224) & 0xFFFFFFFF;
return;
} while (false);
C1867::f1867(1078912, 40, 1080392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l8 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1078912, 40, 1080392);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l6 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
