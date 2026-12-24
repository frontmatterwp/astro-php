<?php
namespace AstroPHP\Internal\Generated;
final class C178 {
public static function f178($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l7 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l7);
if ($t8) { break 1; }
$t9 = ($l7 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l6 + 40; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l6 + 32; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
C179::f179(($l6 + 48) & 0xFFFFFFFF, $l1);
$t18 = C180::f180(($l6 + 32) & 0xFFFFFFFF, 0, 1);
$l7 = $t18 & 255;
$t19 = ($l7 !== 2);
if ($t19) { break 2; }
$t20 = $l6 + 32; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l6 + 36; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l7 = unpack('V', $__astroPHP_M, $t21)[1];
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t20)[1]) + (__mul32($l7, 80))) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF, 80);
$t22 = $l6 + 36; $t23 = ($l7 + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
do {
do {
$t24 = $l1 + 296; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l7 = ((unpack('P', $__astroPHP_M, $t24)[1]) & 0xFFFFFFFF);
$t25 = (($l2 & 255) === ($l7 & 255));
if ($t25) { break 1; }
$t26 = (($l7 & 255) < 2);
if ($t26) { break 1; }
$t27 = $l1 + 312; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = unpack('V', $__astroPHP_M, $t27)[1];
if ($t28) { break 1; }
$l8 = (int)((((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86));
$l7 = $l7;
$t29 = $l1 + 288; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l11 = unpack('P', $__astroPHP_M, $t29)[1];
$l9 = ($l11 & 0xFFFFFFFF);
$l10 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l9 = $l9;
do {
$l7 = $l7;
$t30 = (($l3 & 255) === ($l7 & 255));
if ($t30) { break 1; }
C154::f154(($l6 + 24) & 0xFFFFFFFF, $l2);
C154::f154(($l6 + 16) & 0xFFFFFFFF, $l3);
C154::f154(($l6 + 8) & 0xFFFFFFFF, $l7);
$t31 = $l6 + 24; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l6 + 28; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l6 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l6 + 20; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l6 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l6 + 12; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = C163::f163(unpack('V', $__astroPHP_M, $t31)[1], unpack('V', $__astroPHP_M, $t32)[1], unpack('V', $__astroPHP_M, $t33)[1], unpack('V', $__astroPHP_M, $t34)[1], unpack('V', $__astroPHP_M, $t35)[1], unpack('V', $__astroPHP_M, $t36)[1], $l9, $l10, $l4, $l5);
C144::f144($l1, $t37);
$t38 = $l6 + 40; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l6 + 32; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$l2 = 16;
$l1 = 0;
break 5;
} while (false);
do {
$t44 = $l8;
if ($t44) { break 1; }
$t45 = $l1 + 298; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = (((ord($__astroPHP_M[$t45])) & 1) === 0);
if ($t46) { break 1; }
C150::f150($l1, $l9, $l10);
} while (false);
$t47 = $l1 + 292; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l1 + 548; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
C151::f151(($l6 + 48) & 0xFFFFFFFF, $l1);
$t50 = $l6 + 48; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l11 = unpack('P', $__astroPHP_M, $t50)[1];
$t51 = $l6 + 56; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$l12 = unpack('P', $__astroPHP_M, $t51)[1];
$t52 = $l1 + 296; $t53 = $l12; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l1 + 288; $t55 = $l11; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$l7 = $l2 & 255;
$t56 = ($l7 === ((($l12 & 0xFFFFFFFF)) & 255));
if ($t56) { break 3; }
C179::f179(($l6 + 48) & 0xFFFFFFFF, $l1);
do {
$t57 = $l6 + 36; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l6 + 40; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l9 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = ((unpack('V', $__astroPHP_M, $t57)[1]) !== $l9);
if ($t59) { break 1; }
$t60 = C180::f180(($l6 + 32) & 0xFFFFFFFF, $l9, 1);
$l9 = $t60 & 255;
$t61 = ($l9 !== 2);
if ($t61) { break 7; }
} while (false);
$t62 = $l6 + 32; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l6 + 36; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l9 = unpack('V', $__astroPHP_M, $t63)[1];
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t62)[1]) + (__mul32($l9, 80))) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF, 80);
$t64 = $l6 + 36; $t65 = ($l9 + 1) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1 + 296; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l10 = unpack('V', $__astroPHP_M, $t66)[1];
$l9 = $l10 & 255;
$t67 = ($l7 === $l9);
if ($t67) { break 2; }
$t68 = ($l9 < 2);
if ($t68) { break 2; }
$l7 = $l10;
$t69 = $l1 + 288; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$l11 = unpack('P', $__astroPHP_M, $t69)[1];
$l9 = ($l11 & 0xFFFFFFFF);
$l10 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$t70 = $l1 + 312; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ((unpack('V', $__astroPHP_M, $t70)[1]) === 0);
if ($t71) { continue 1; }
break;
}
} while (false);
$t72 = $l6 + 40; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$t73 = $l0 + 8; $t74 = unpack('P', $__astroPHP_M, $t72)[1]; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
__st64($__astroPHP_M, $t73, $t74);
$t75 = $l6 + 32; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l0; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$l2 = 16;
$l1 = 0;
break 2;
} while (false);
$t78 = $l6 + 32; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l0; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l6 + 40; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l0 + 8; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l0 + 16; $t85 = 1; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l2 = 20;
$t86 = $l1 + 548; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l1 = ((unpack('V', $__astroPHP_M, $t86)[1]) + 4294967295) & 0xFFFFFFFF;
} while (false);
$t87 = (($l0 + $l2) & 0xFFFFFFFF); $t88 = $l1; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 128) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l7 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l9 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
