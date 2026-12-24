<?php
namespace AstroPHP\Internal\Generated;
final class C998 {
public static function f998($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$l1 = $l5;
$l8 = 4294967295;
do {
do {
$t7 = $l5;
if ($t7 === 0) { break 9; } elseif ($t7 === 1) { break 1; } else { break 2; }
} while (false);
$t8 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l9 = unpack('V', $__astroPHP_M, $t8)[1];
$l1 = 1;
break 3;
} while (false);
do {
do {
do {
$t9 = $l5;
if ($t9) { break 1; }
$l9 = 4;
$l1 = 0;
break 2;
} while (false);
C87::f87();
do {
$l1 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t10 = C83::f83($l1, 4);
$l9 = $t10;
$t11 = $l9;
if ($t11) { break 1; }
$l9 = $l1;
$l1 = 4;
$l8 = 1;
break 3;
} while (false);
$l9 = $l9;
$l1 = $l5;
} while (false);
$l8 = 0;
} while (false);
$l2 = $l1;
$l1 = $l9;
$t12 = $l8;
if ($t12) { break 3; }
do {
$t13 = $l5;
if ($t13) { break 1; }
$l9 = 0;
break 7;
} while (false);
$l9 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t14 = ($l9 === 0);
if ($t14) { break 5; }
__copy($__astroPHP_M, $l1, $l7, $l9);
break 5;
} while (false);
$l9 = $l5;
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
} while (false);
$l8 = 4294967295;
break 5;
} while (false);
C1851::f1851($l2, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l10 = ord($__astroPHP_M[$t16]);
$t17 = $l10;
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 5; } elseif ($t17 === 2) { break 2; } else { break 1; }
} while (false);
$t18 = ($l4 === 0);
if ($t18) { break 2; }
break 3;
} while (false);
$t19 = ($l4 === 0);
if ($t19) { break 2; }
} while (false);
C1020::f1020(($l3 + 20) & 0xFFFFFFFF, $l1, $l2);
$t20 = $l3 + 20; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l5 = unpack('V', $__astroPHP_M, $t20)[1];
do {
do {
$t21 = ($l10 === 1);
if ($t21) { break 1; }
do {
do {
$t22 = ($l5 === 4294967295);
if ($t22) { break 1; }
$t23 = $l3 + 28; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t23)[1]) === 0));
break 2;
} while (false);
$t24 = $l3 + 24; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = (unpack('V', $__astroPHP_M, $t24)[1]) ^ 1;
} while (false);
$l5 = ($l5) ? 1 : $l10;
break 2;
} while (false);
$t25 = (((($l3 + 20) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
$t27 = ($l5 !== 4294967295);
if ($t27) { break 1; }
$t28 = $l3 + 24; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = unpack('V', $__astroPHP_M, $t28)[1];
if ($t29) { break 1; }
$t30 = $l3 + 20; $t31 = 4294967295; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
} while (false);
C984::f984(($l3 + 20) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t32 = $l3 + 28; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 8; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l0; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l0 + 12; $t39 = $l5; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
break 6;
} while (false);
do {
do {
$t40 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l11 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l11 === 4294967295);
if ($t41) { break 1; }
$t42 = $l1 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l9 = unpack('V', $__astroPHP_M, $t43)[1];
break 2;
} while (false);
do {
$t44 = $l1 + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = ((unpack('V', $__astroPHP_M, $t44)[1]) === 1);
if ($t45) { break 1; }
$l5 = 0;
$l9 = 4;
break 2;
} while (false);
$l5 = 1;
$l9 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l12 = $l9;
$l9 = $l5;
do {
do {
$t46 = $l2; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l13 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l13 === 4294967295);
if ($t47) { break 1; }
$t48 = $l2 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l5 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l2 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l8 = unpack('V', $__astroPHP_M, $t49)[1];
break 2;
} while (false);
do {
$t50 = $l2 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ((unpack('V', $__astroPHP_M, $t50)[1]) === 1);
if ($t51) { break 1; }
$l5 = 0;
$l8 = 4;
break 2;
} while (false);
$l5 = 1;
$l8 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l14 = $l8;
do {
do {
$l5 = $l5;
$t52 = ($l9 === $l5);
if ($t52) { break 1; }
$l5 = (((int)(($l9 > $l5))) - ((int)(($l9 < $l5)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l5 = ($l14 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = $l5;
$l5 = $l5;
$l9 = ($l12 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
$l15 = $l15;
do {
$l8 = $l9;
$l16 = (int)(($l12 === $l8));
$t53 = ($l16 === 0);
if ($t53) { break 1; }
$l6 = $l15;
break 3;
} while (false);
$l7 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l9 = ($l5 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l6 = (int)(($l14 === $l5));
$t54 = ($l6 === 0);
if ($t54) { break 1; }
$l17 = 1;
$l18 = 0;
break 2;
} while (false);
$t55 = $l7; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l17 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = $l9; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l18 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = (((int)(($l17 > $l18))) - ((int)(($l17 < $l18)))) & 0xFFFFFFFF;
$l18 = (int)(($l17 === $l18));
$l17 = ($l18) ? 4294967294 : $t57;
$l18 = $l18;
} while (false);
$l19 = ($l6) ? $l15 : $l9;
$l15 = $l19;
$l5 = ($l6) ? $l5 : $l9;
$l9 = ($l16) ? $l8 : $l7;
$l6 = $l19;
$l7 = $l17;
$t58 = $l18;
if ($t58) { continue 1; }
break;
}
} while (false);
$l9 = $l6;
$l5 = $l7;
$t59 = ($l12 !== $l8);
if ($t59) { break 1; }
$l5 = (($l14 !== $l9)) ? 4294967295 : 0;
} while (false);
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
$t60 = $l5 & 255;
if ($t60 === 0) { break 2; } elseif ($t60 === 1) { break 3; } else { break 1; }
} while (false);
$t61 = $l2 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l5 = unpack('V', $__astroPHP_M, $t61)[1];
do {
do {
$t62 = ($l13 === 4294967295);
if ($t62) { break 1; }
$t63 = $l2 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l7 = unpack('V', $__astroPHP_M, $t63)[1];
$l8 = $l5;
$l6 = 4294967295;
do {
do {
$t64 = $l5;
if ($t64 === 0) { break 14; } elseif ($t64 === 1) { break 1; } else { break 2; }
} while (false);
$t65 = $l7; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l9 = unpack('V', $__astroPHP_M, $t65)[1];
$l8 = 1;
break 3;
} while (false);
do {
do {
do {
$t66 = $l5;
if ($t66) { break 1; }
$l9 = 4;
$l8 = 0;
break 2;
} while (false);
C87::f87();
do {
$l8 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t67 = C83::f83($l8, 4);
$l9 = $t67;
$t68 = $l9;
if ($t68) { break 1; }
$l9 = $l8;
$l8 = 4;
$l6 = 1;
break 3;
} while (false);
$l9 = $l9;
$l8 = $l5;
} while (false);
$l6 = 0;
} while (false);
$l2 = $l8;
$l8 = $l9;
$t69 = $l6;
if ($t69) { break 5; }
do {
$t70 = $l5;
if ($t70) { break 1; }
$l9 = 0;
break 12;
} while (false);
$l9 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t71 = ($l9 === 0);
if ($t71) { break 10; }
__copy($__astroPHP_M, $l8, $l7, $l9);
break 10;
} while (false);
$l9 = $l5;
$t72 = $l2 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l8 = unpack('V', $__astroPHP_M, $t72)[1];
} while (false);
$l6 = 4294967295;
break 10;
} while (false);
$t73 = 0 + 1105504; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l0 + 8; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = 0 + 1105496; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l0; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
break 14;
} while (false);
$t79 = $l1 + 8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l5 = unpack('V', $__astroPHP_M, $t79)[1];
do {
do {
$t80 = ($l11 === 4294967295);
if ($t80) { break 1; }
$t81 = $l1 + 4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l6 = unpack('V', $__astroPHP_M, $t81)[1];
$l1 = $l5;
$l8 = 4294967295;
do {
do {
$t82 = $l5;
if ($t82 === 0) { break 9; } elseif ($t82 === 1) { break 1; } else { break 2; }
} while (false);
$t83 = $l6; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l9 = unpack('V', $__astroPHP_M, $t83)[1];
$l1 = 1;
break 3;
} while (false);
do {
do {
do {
$t84 = $l5;
if ($t84) { break 1; }
$l9 = 4;
$l1 = 0;
break 2;
} while (false);
C87::f87();
do {
$l1 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t85 = C83::f83($l1, 4);
$l9 = $t85;
$t86 = $l9;
if ($t86) { break 1; }
$l9 = $l1;
$l1 = 4;
$l8 = 1;
break 3;
} while (false);
$l9 = $l9;
$l1 = $l5;
} while (false);
$l8 = 0;
} while (false);
$l7 = $l1;
$l1 = $l9;
$t87 = $l8;
if ($t87) { break 4; }
do {
$t88 = $l5;
if ($t88) { break 1; }
$l9 = 0;
break 7;
} while (false);
$l9 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t89 = ($l9 === 0);
if ($t89) { break 5; }
__copy($__astroPHP_M, $l1, $l6, $l9);
break 5;
} while (false);
$l9 = $l5;
$t90 = $l1 + 4; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l1 = unpack('V', $__astroPHP_M, $t90)[1];
} while (false);
$l8 = 4294967295;
break 5;
} while (false);
C1851::f1851($l2, $l8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l7, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l5;
} while (false);
$l1 = $l1;
$l8 = $l7;
} while (false);
$t91 = $l3 + 28; $t92 = $l9; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 24; $t94 = $l1; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 20; $t96 = $l8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
C995::f995(($l3 + 20) & 0xFFFFFFFF, $l2);
$t97 = $l3 + 28; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = $l3 + 16; $t99 = unpack('V', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 20; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$l20 = unpack('P', $__astroPHP_M, $t100)[1];
$t101 = $l3 + 8; $t102 = $l20; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$l5 = ($l20 & 0xFFFFFFFF);
do {
do {
$t103 = ($l10 === 1);
if ($t103) { break 1; }
do {
do {
$t104 = ($l5 === 4294967295);
if ($t104) { break 1; }
$t105 = $l3 + 16; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l5 = (int)(((unpack('V', $__astroPHP_M, $t105)[1]) === 0));
break 2;
} while (false);
$t106 = $l3 + 12; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l5 = (unpack('V', $__astroPHP_M, $t106)[1]) ^ 1;
} while (false);
$l5 = ($l5) ? 1 : $l10;
break 2;
} while (false);
$t107 = (((($l3 + 8) & 0xFFFFFFFF) + ((($l5 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t108 = 0; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
do {
$t109 = ($l5 !== 4294967295);
if ($t109) { break 1; }
$t110 = $l3 + 12; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = unpack('V', $__astroPHP_M, $t110)[1];
if ($t111) { break 1; }
$t112 = $l3 + 8; $t113 = 4294967295; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
__st64($__astroPHP_M, $t112, $t113);
} while (false);
C984::f984(($l3 + 8) & 0xFFFFFFFF);
$l5 = 1;
} while (false);
$t114 = $l3 + 16; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l0 + 8; $t116 = unpack('V', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l3 + 8; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
$t118 = $l0; $t119 = unpack('P', $__astroPHP_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
$t120 = $l0 + 12; $t121 = $l5; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255);
break 8;
} while (false);
$l9 = $l5;
} while (false);
$l8 = $l8;
$l6 = $l2;
} while (false);
$t122 = $l3 + 28; $t123 = $l9; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l3 + 24; $t125 = $l8; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3 + 20; $t127 = $l6; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
C995::f995(($l3 + 20) & 0xFFFFFFFF, $l1);
$t128 = $l3 + 28; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$l5 = unpack('V', $__astroPHP_M, $t128)[1];
$t129 = $l3 + 24; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l9 = unpack('V', $__astroPHP_M, $t129)[1];
do {
do {
$t130 = $l3 + 20; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l8 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = ($l8 === 4294967295);
if ($t131) { break 1; }
$l1 = (int)(($l5 === 0));
break 2;
} while (false);
$l1 = $l9 ^ 1;
} while (false);
$t132 = $l0 + 8; $t133 = $l5; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$t134 = $l0 + 4; $t135 = $l9; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l0; $t137 = $l8; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l0 + 12; $t139 = ($l1 & 1) ? 1 : $l4; if ($t138 < 0 || $t138 + 1 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255);
break 5;
} while (false);
$t140 = $l2 + 8; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l5 = unpack('V', $__astroPHP_M, $t140)[1];
do {
do {
do {
do {
do {
do {
$t141 = $l2; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$t142 = ((unpack('V', $__astroPHP_M, $t141)[1]) === 4294967295);
if ($t142) { break 1; }
$t143 = $l2 + 4; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l6 = unpack('V', $__astroPHP_M, $t143)[1];
$l1 = $l5;
$l8 = 4294967295;
do {
do {
$t144 = $l5;
if ($t144 === 0) { break 8; } elseif ($t144 === 1) { break 1; } else { break 2; }
} while (false);
$t145 = $l6; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l9 = unpack('V', $__astroPHP_M, $t145)[1];
$l1 = 1;
break 3;
} while (false);
do {
do {
do {
$t146 = $l5;
if ($t146) { break 1; }
$l9 = 4;
$l1 = 0;
break 2;
} while (false);
C87::f87();
do {
$l1 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t147 = C83::f83($l1, 4);
$l9 = $t147;
$t148 = $l9;
if ($t148) { break 1; }
$l9 = $l1;
$l1 = 4;
$l8 = 1;
break 3;
} while (false);
$l9 = $l9;
$l1 = $l5;
} while (false);
$l8 = 0;
} while (false);
$l7 = $l1;
$l1 = $l9;
$t149 = $l8;
if ($t149) { break 3; }
do {
$t150 = $l5;
if ($t150) { break 1; }
$l9 = 0;
break 6;
} while (false);
$l9 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t151 = ($l9 === 0);
if ($t151) { break 4; }
__copy($__astroPHP_M, $l1, $l6, $l9);
break 4;
} while (false);
$l9 = $l5;
$t152 = $l2 + 4; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l1 = unpack('V', $__astroPHP_M, $t152)[1];
} while (false);
$l8 = 4294967295;
break 4;
} while (false);
C1851::f1851($l7, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l5;
} while (false);
$l1 = $l1;
$l8 = $l7;
} while (false);
$t153 = $l0 + 8; $t154 = $l9; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l0 + 4; $t156 = $l1; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l0; $t158 = $l8; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l0 + 12; $t160 = $l4; if ($t159 < 0 || $t159 + 1 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255);
break 4;
} while (false);
$l9 = $l5;
} while (false);
$l1 = $l1;
$l8 = $l2;
} while (false);
$t161 = $l0 + 8; $t162 = $l9; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l0 + 4; $t164 = $l1; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l0; $t166 = $l8; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l0 + 12; $t168 = $l6; if ($t167 < 0 || $t167 + 1 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
