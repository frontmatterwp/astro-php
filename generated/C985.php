<?php
namespace AstroPHP\Internal\Generated;
final class C985 {
public static function f985($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
$t0 = $l1;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 3; } else { break 2; }
} while (false);
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
$t3 = $l0 + 8; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
break 3;
} while (false);
$t5 = $l0 + 4; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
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
$t7 = ((__popcnt($l1)) === 1);
if ($t7) { break 1; }
do {
do {
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 4294967295);
if ($t9) { break 1; }
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = ((unpack('V', $__astroPHP_M, $t10)[1]) << (2 & 31)) & 0xFFFFFFFF;
$t11 = $l0 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
break 2;
} while (false);
do {
$t12 = $l0 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) === 1);
if ($t13) { break 1; }
$l3 = 0;
$l4 = 4;
break 2;
} while (false);
$l3 = 4;
$l4 = ($l0 + 8) & 0xFFFFFFFF;
} while (false);
$l4 = $l4;
do {
$l3 = $l3;
$t14 = $l3;
if ($t14) { break 1; }
$l8 = 0;
break 5;
} while (false);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l5 = (($l3 >> (2 & 31)) + 1) & 0xFFFFFFFF;
$l6 = $l5 & 3;
$l9 = $l1;
$t15 = ($l3 >= 12);
if ($t15) { break 2; }
$l10 = 0;
$l1 = $l4;
break 3;
} while (false);
$t16 = $l0; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$l9 = unpack('P', $__astroPHP_M, $t16)[1];
$t17 = 0 + 1105352; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = 0 + 1105360; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2; $t25 = $l9; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l2 + 8; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
do {
do {
$t28 = $l2 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
$l5 = ($l9 & 0xFFFFFFFF);
$l3 = (($l5 === 4294967294)) ? $l4 : $l2;
$t29 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ((unpack('V', $__astroPHP_M, $t29)[1]) === 4294967295);
if ($t30) { break 1; }
$t31 = $l3 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t31)[1]) === 0));
break 2;
} while (false);
$t32 = $l3 + 4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l3 = (unpack('V', $__astroPHP_M, $t32)[1]) ^ 1;
} while (false);
do {
$t33 = $l3;
if ($t33) { break 1; }
C982::f982(($l2 + 16) & 0xFFFFFFFF, $l2, (int)(($l1 === 0)), (__ctz32($l1)) & 31);
break 10;
} while (false);
do {
$t34 = ($l5 === 4294967294);
if ($t34) { break 1; }
$t35 = $l2 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l2 + 24; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l2 + 16; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
break 10;
} while (false);
$t41 = $l4 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
do {
do {
$t42 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ((unpack('V', $__astroPHP_M, $t42)[1]) === 4294967295);
if ($t43) { break 1; }
$t44 = $l4 + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l6 = unpack('V', $__astroPHP_M, $t44)[1];
$l4 = $l1;
$l5 = 4294967295;
do {
do {
$t45 = $l1;
if ($t45 === 0) { break 12; } elseif ($t45 === 1) { break 1; } else { break 2; }
} while (false);
$t46 = $l6; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l3 = unpack('V', $__astroPHP_M, $t46)[1];
$l4 = 1;
break 3;
} while (false);
do {
do {
do {
$t47 = $l1;
if ($t47) { break 1; }
$l3 = 4;
$l4 = 0;
break 2;
} while (false);
C87::f87();
do {
$l4 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t48 = C83::f83($l4, 4);
$l3 = $t48;
$t49 = $l3;
if ($t49) { break 1; }
$l3 = $l4;
$l4 = 4;
$l5 = 1;
break 3;
} while (false);
$l3 = $l3;
$l4 = $l1;
} while (false);
$l5 = 0;
} while (false);
$l7 = $l4;
$l4 = $l3;
$t50 = $l5;
if ($t50) { break 6; }
do {
$t51 = $l1;
if ($t51) { break 1; }
$l3 = 0;
break 10;
} while (false);
$l3 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t52 = ($l3 === 0);
if ($t52) { break 8; }
__copy($__astroPHP_M, $l4, $l6, $l3);
break 8;
} while (false);
$l3 = $l1;
$t53 = $l4 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l4 = unpack('V', $__astroPHP_M, $t53)[1];
} while (false);
$l5 = 4294967295;
break 8;
} while (false);
$l3 = $l5 & 2147483644;
$l10 = 0;
$l1 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t54 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l10 = __add64((__mul64((unpack('V', $__astroPHP_M, $t54)[1]), $l9)), $l10);
$t55 = $l1; $t56 = $l10; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$l4 = ($l1 + 4) & 0xFFFFFFFF;
$t57 = $l4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l10 = __add64((__mul64((unpack('V', $__astroPHP_M, $t57)[1]), $l9)), (__shru64($l10, 32)));
$t58 = $l4; $t59 = $l10; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t60 = $l4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l10 = __add64((__mul64((unpack('V', $__astroPHP_M, $t60)[1]), $l9)), (__shru64($l10, 32)));
$t61 = $l4; $t62 = $l10; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$l4 = ($l1 + 12) & 0xFFFFFFFF;
$t63 = $l4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l10 = __add64((__mul64((unpack('V', $__astroPHP_M, $t63)[1]), $l9)), (__shru64($l10, 32)));
$t64 = $l4; $t65 = $l10; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l4 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l3 = $l4;
$l8 = __shru64($l10, 32);
$l10 = $l8;
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$l1 = $l5;
$t66 = $l4;
if ($t66) { continue 1; }
break;
}
$l10 = $l8;
$l1 = $l5;
$l8 = $l8;
$t67 = ($l6 === 0);
if ($t67) { break 2; }
} while (false);
$l3 = $l6;
$l10 = $l10;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t68 = $l1; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l10 = __add64((__mul64((unpack('V', $__astroPHP_M, $t68)[1]), $l9)), $l10);
$t69 = $l1; $t70 = $l10; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$l8 = __shru64($l10, 32);
$l10 = $l8;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l8 = $l8;
$t71 = $l4;
if ($t71) { continue 1; }
break;
}
} while (false);
$l9 = $l8;
$t72 = ($l9 === 0);
if ($t72) { break 7; }
$l1 = ($l9 & 0xFFFFFFFF);
do {
$t73 = $l0; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l4 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l4 === 4294967295);
if ($t74) { break 1; }
do {
$t75 = $l0 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l3 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l3 !== $l4);
if ($t76) { break 1; }
C976::f976($l0);
} while (false);
$t77 = $l0 + 8; $t78 = ($l3 + 1) & 0xFFFFFFFF; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l0 + 4; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = (((unpack('V', $__astroPHP_M, $t79)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t81 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
break 8;
} while (false);
do {
$t82 = $l0 + 4; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ((unpack('V', $__astroPHP_M, $t82)[1]) !== 1);
if ($t83) { break 1; }
$t84 = $l0 + 8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l6 = unpack('V', $__astroPHP_M, $t84)[1];
C87::f87();
$t85 = C83::f83(8, 4);
$l3 = $t85;
$l5 = ($l3) ? 2 : 4;
$l4 = ($l3) ? $l3 : 8;
$t86 = ($l3 === 0);
if ($t86) { break 3; }
$t87 = $l4 + 4; $t88 = $l1; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l4; $t90 = $l6; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 8; $t92 = 2; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0 + 4; $t94 = $l4; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0; $t96 = $l5; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
break 8;
} while (false);
$t97 = $l0 + 8; $t98 = $l1; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l0 + 4; $t100 = 1; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
break 7;
} while (false);
C1851::f1851($l7, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l5, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l1;
} while (false);
$l4 = $l4;
$l5 = $l7;
} while (false);
$t101 = $l2 + 24; $t102 = $l3; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 20; $t104 = $l4; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = $l2 + 16; $t106 = $l5; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
} while (false);
do {
$t107 = $l0; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l1 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = ($l1 === 4294967295);
if ($t108) { break 1; }
$t109 = ($l1 === 0);
if ($t109) { break 1; }
$t110 = $l0 + 4; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
C84::f84(unpack('V', $__astroPHP_M, $t110)[1], ($l1 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t111 = $l2 + 24; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = $l0 + 8; $t113 = unpack('V', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l2 + 16; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
$t115 = $l0; $t116 = unpack('P', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
__st64($__astroPHP_M, $t115, $t116);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
