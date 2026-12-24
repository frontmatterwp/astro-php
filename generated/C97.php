<?php
namespace AstroPHP\Internal\Generated;
final class C97 {
public static function f97($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 402; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$l4 = (ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8));
C87::f87();
do {
do {
do {
do {
$t2 = C83::f83(456, 8);
$l5 = $t2;
$t3 = ($l5 === 0);
if ($t3) { break 1; }
$t4 = $l5 + 402; $t5 = 0; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l5 + 264; $t7 = 0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 402; if ($t9 < 0 || $t9 + 2 > $__astroPHP_N) __oob($t9);
$l7 = (ord($__astroPHP_M[$t9]) | (ord($__astroPHP_M[$t9 + 1]) << 8));
$l8 = (($l6 ^ 4294967295) + $l7) & 0xFFFFFFFF;
$t10 = $l5 + 402; $t11 = $l8; if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$l9 = ($l3 + 268) & 0xFFFFFFFF;
$l10 = ($l9 + (__mul32($l6, 12))) & 0xFFFFFFFF;
$t12 = $l10 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l2 + 48; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l10; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 40; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l10 = ($l3 + (__mul32($l6, 24))) & 0xFFFFFFFF;
$t18 = $l10 + 16; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 72; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l10 + 8; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 64; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l10; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l2 + 56; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = ($l8 >= 12);
if ($t27) { break 2; }
$l11 = ($l6 + 1) & 0xFFFFFFFF;
$l10 = ($l7 - $l11) & 0xFFFFFFFF;
$t28 = ($l10 !== $l8);
if ($t28) { break 3; }
do {
$l8 = __mul32($l10, 12);
$t29 = ($l8 === 0);
if ($t29) { break 1; }
__copy($__astroPHP_M, ($l5 + 268) & 0xFFFFFFFF, ($l9 + (__mul32($l11, 12))) & 0xFFFFFFFF, $l8);
} while (false);
do {
$l8 = __mul32($l10, 24);
$t30 = ($l8 === 0);
if ($t30) { break 1; }
__copy($__astroPHP_M, $l5, ($l3 + (__mul32($l11, 24))) & 0xFFFFFFFF, $l8);
} while (false);
$t31 = $l3 + 402; $t32 = $l6; if ($t31 < 0 || $t31 + 2 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255);
$t33 = $l2 + 40; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l2; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l2 + 48; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l2 + 8; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 56; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l2 + 16; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l2 + 64; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l2 + 24; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l2 + 72; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l2 + 32; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l5 + 402; if ($t48 < 0 || $t48 + 2 > $__astroPHP_N) __oob($t48);
$l10 = (ord($__astroPHP_M[$t48]) | (ord($__astroPHP_M[$t48 + 1]) << 8));
$l8 = ($l10 + 1) & 0xFFFFFFFF;
do {
$t49 = ($l10 > 11);
if ($t49) { break 1; }
$l7 = ($l4 - $l6) & 0xFFFFFFFF;
$t50 = ($l7 !== $l8);
if ($t50) { break 5; }
do {
$l7 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
$t51 = ($l7 === 0);
if ($t51) { break 1; }
__copy($__astroPHP_M, ($l5 + 408) & 0xFFFFFFFF, ((($l3 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 412) & 0xFFFFFFFF, $l7);
} while (false);
$l4 = $l8 & 3;
$t52 = $l1 + 4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l7 = unpack('V', $__astroPHP_M, $t52)[1];
$l1 = 0;
do {
do {
$t53 = ($l10 < 3);
if ($t53) { break 1; }
$l10 = (0 - ($l8 & 28)) & 0xFFFFFFFF;
$l1 = 3;
$l6 = ($l5 + 420) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$t54 = (($l6 + 4294967284) & 0xFFFFFFFF); if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l8 = unpack('V', $__astroPHP_M, $t54)[1];
$l1 = $l1;
$t55 = $l8 + 400; $t56 = ($l1 + 4294967293) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 2 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255);
$t57 = $l8 + 264; $t58 = $l5; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = (($l6 + 4294967288) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l8 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l8 + 400; $t61 = ($l1 + 4294967294) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 2 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255);
$t62 = $l8 + 264; $t63 = $l5; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = (($l6 + 4294967292) & 0xFFFFFFFF); if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l8 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l8 + 400; $t66 = ($l1 + 4294967295) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 2 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255);
$t67 = $l8 + 264; $t68 = $l5; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l6; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l8 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l8 + 400; $t71 = $l1; if ($t70 < 0 || $t70 + 2 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255);
$t72 = $l8 + 264; $t73 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$l8 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l8;
$l6 = ($l6 + 16) & 0xFFFFFFFF;
$t74 = ((($l10 + $l8) & 0xFFFFFFFF) !== 3);
if ($t74) { continue 1; }
break;
}
$t75 = ($l4 === 0);
if ($t75) { break 2; }
$l1 = ($l8 + 4294967293) & 0xFFFFFFFF;
} while (false);
$l6 = $l4;
$l8 = $l1;
$l1 = ((((($l8 << (2 & 31)) & 0xFFFFFFFF) + $l5) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$l8 = $l8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t76 = $l1; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l10 = unpack('V', $__astroPHP_M, $t76)[1];
$l8 = $l8;
$t77 = $l10 + 400; $t78 = $l8; if ($t77 < 0 || $t77 + 2 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255);
$t79 = $l10 + 264; $t80 = $l5; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$l10 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l6 = $l10;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t81 = $l10;
if ($t81) { continue 1; }
break;
}
} while (false);
$t82 = $l0 + 44; $t83 = $l7; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l0 + 40; $t85 = $l3; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = $l2; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = $l0; $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l2 + 8; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
$t90 = $l0 + 8; $t91 = unpack('P', $__astroPHP_M, $t89)[1]; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
__st64($__astroPHP_M, $t90, $t91);
$t92 = $l2 + 16; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l0 + 16; $t94 = unpack('P', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l2 + 24; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
$t96 = $l0 + 24; $t97 = unpack('P', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
__st64($__astroPHP_M, $t96, $t97);
$t98 = $l2 + 32; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$t99 = $l0 + 32; $t100 = unpack('P', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
$t101 = $l0 + 52; $t102 = $l7; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l0 + 48; $t104 = $l5; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1872::f1872(0, $l8, 12, 1060824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1855::f1855(8, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872(0, $l8, 11, 1060960);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1060856, 40, 1060896);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1867::f1867(1060856, 40, 1060896);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
