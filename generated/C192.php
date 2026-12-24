<?php
namespace AstroPHP\Internal\Generated;
final class C192 {
public static function f192($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l6 = unpack('P', $__astroPHP_M, $t0)[1];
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
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l3 = ((unpack('P', $__astroPHP_M, $t1)[1]) & 0xFFFFFFFF);
$l4 = $l3 & 255;
$t2 = ($l4 + 4294967136) & 0xFFFFFFFF;
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 5; } elseif ($t2 === 3) { break 5; } else { break 1; }
} while (false);
$t3 = ($l4 === 108);
if ($t3) { break 2; }
} while (false);
$t4 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t4) { break 9; }
C515::f515(($l2 + 48) & 0xFFFFFFFF, $l1);
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l5 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l4 >= 24);
if ($t8) { break 7; }
$l1 = 0;
break 8;
} while (false);
do {
$t9 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t9) { break 1; }
$t10 = $l1 + 298; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = (((ord($__astroPHP_M[$t10])) & 1) === 0);
if ($t11) { break 1; }
C150::f150($l1, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
} while (false);
$t12 = $l1 + 292; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 548; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 48; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l6 = unpack('P', $__astroPHP_M, $t15)[1];
$t16 = $l2 + 56; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 296; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 288; $t20 = $l6; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l1 + 553; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l5 = ord($__astroPHP_M[$t21]);
$t22 = $l1 + 553; $t23 = $l5 | 1; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
C177::f177(($l2 + 32) & 0xFFFFFFFF, $l1, 1);
$t24 = $l2 + 36; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l4 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l2 + 32; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l3 = ord($__astroPHP_M[$t25]);
$t26 = $l1 + 553; $t27 = $l5; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
do {
$t28 = $l1 + 296; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) === 131);
if ($t29) { break 1; }
C149::f149($l1, 131);
} while (false);
$t30 = $l1 + 292; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 548; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t33 = $l2 + 48; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l6 = unpack('P', $__astroPHP_M, $t33)[1];
$t34 = $l2 + 56; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 296; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l1 + 288; $t38 = $l6; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = (($l3 & 255) + 4294967294) & 0xFFFFFFFF;
if ($t39 === 0) { break 3; } elseif ($t39 === 1) { break 10; } elseif ($t39 === 2) { break 10; } elseif ($t39 === 3) { break 4; } elseif ($t39 === 4) { break 5; } else { break 10; }
} while (false);
C235::f235(($l2 + 48) & 0xFFFFFFFF, $l1);
do {
do {
$t40 = $l1 + 544; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l5 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l5 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l3 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l3 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l4 >= 32);
if ($t43) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l4 = (($l4 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t44 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = ($l4 < (unpack('V', $__astroPHP_M, $t44)[1]));
if ($t45) { break 1; }
$t46 = $l3 + 16; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$l1 = $l4;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t48 = $l3;
if ($t48) { break 1; }
$t49 = C1786::f1786($l5, 4, 32);
$l1 = $t49;
} while (false);
$l1 = $l1;
$t50 = ($l1 === 0);
if ($t50) { break 8; }
$t51 = $l2 + 72; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l1 + 24; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l2 + 64; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 16; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l2 + 56; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$t58 = $l1 + 8; $t59 = unpack('P', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
__st64($__astroPHP_M, $t58, $t59);
$t60 = $l2 + 48; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l1; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$l3 = 1;
$l1 = $l1;
break 10;
} while (false);
$t63 = C812::f812(($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
C144::f144($l1, $t63);
$t64 = $l1 + 544; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
C1603::f1603(($l2 + 40) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t64)[1]);
$t65 = $l2 + 40; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$l3 = ord($__astroPHP_M[$t65]);
$t66 = $l2 + 44; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l1 = unpack('V', $__astroPHP_M, $t66)[1];
break 9;
} while (false);
$t67 = $l4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l4 + 4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = C813::f813(unpack('V', $__astroPHP_M, $t67)[1], unpack('V', $__astroPHP_M, $t68)[1]);
C144::f144($l1, $t69);
$t70 = $l1 + 544; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
C1603::f1603(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t70)[1]);
$t71 = $l2 + 24; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$l3 = ord($__astroPHP_M[$t71]);
$t72 = $l2 + 28; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l1 = unpack('V', $__astroPHP_M, $t72)[1];
break 8;
} while (false);
$l3 = 2;
$l1 = $l4;
break 7;
} while (false);
$t73 = C1572::f1572($l4);
$t74 = ($t73 === 0);
if ($t74) { break 5; }
$l3 = 3;
$l1 = $l4;
break 6;
} while (false);
$l1 = 0;
$l4 = (($l4 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t75 = $l3; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ($l4 < (unpack('V', $__astroPHP_M, $t75)[1]));
if ($t76) { break 1; }
$t77 = $l3 + 16; $t78 = $l4; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$l1 = $l4;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t79 = $l3;
if ($t79) { break 1; }
$t80 = C1786::f1786($l5, 4, 24);
$l1 = $t80;
} while (false);
$l1 = $l1;
$t81 = ($l1 === 0);
if ($t81) { break 2; }
$t82 = $l2 + 64; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$t83 = $l1 + 16; $t84 = unpack('P', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$t85 = $l2 + 56; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$t86 = $l1 + 8; $t87 = unpack('P', $__astroPHP_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$t88 = $l2 + 48; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l1; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
$l3 = 0;
$l1 = $l1;
break 4;
} while (false);
$t91 = C813::f813(($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
C144::f144($l1, $t91);
$t92 = $l1 + 544; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
C1603::f1603($l2, unpack('V', $__astroPHP_M, $t92)[1]);
$t93 = $l2; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$l3 = ord($__astroPHP_M[$t93]);
$t94 = $l2 + 4; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l1 = unpack('V', $__astroPHP_M, $t94)[1];
break 3;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t95 = $l2 + 52; $t96 = $l4; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l2 + 48; $t98 = $l3; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255);
C1504::f1504(($l2 + 16) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$t99 = $l2 + 16; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = $l2 + 20; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = C812::f812(unpack('V', $__astroPHP_M, $t99)[1], unpack('V', $__astroPHP_M, $t100)[1]);
C144::f144($l1, $t101);
$t102 = $l1 + 544; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
C1603::f1603(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t102)[1]);
$t103 = $l2 + 8; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$l3 = ord($__astroPHP_M[$t103]);
$t104 = $l2 + 12; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l1 = unpack('V', $__astroPHP_M, $t104)[1];
} while (false);
$t105 = $l0; $t106 = $l3; if ($t105 < 0 || $t105 + 1 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255);
$t107 = $l0 + 4; $t108 = $l1; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
