<?php
namespace AstroPHP\Internal\Generated;
final class C982 {
public static function f982($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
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
$t1 = $l2;
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
do {
$t3 = ($l5 === 4294967294);
if ($t3) { break 1; }
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$l6 = $l6;
$l5 = $l5;
break 8;
} while (false);
$t5 = $l6 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
$t6 = $l6; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
$t8 = $l6 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l9 = unpack('V', $__astroPHP_M, $t8)[1];
$l6 = $l8;
$l5 = 4294967295;
do {
do {
$t9 = $l8;
if ($t9 === 0) { break 11; } elseif ($t9 === 1) { break 1; } else { break 2; }
} while (false);
$t10 = $l9; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l7 = unpack('V', $__astroPHP_M, $t10)[1];
$l6 = 1;
break 3;
} while (false);
do {
do {
do {
$t11 = $l8;
if ($t11) { break 1; }
$l5 = 4;
$l6 = 0;
break 2;
} while (false);
C87::f87();
do {
$l6 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t12 = C83::f83($l6, 4);
$l5 = $t12;
$t13 = $l5;
if ($t13) { break 1; }
$l5 = $l6;
$l6 = 4;
$l7 = 1;
break 3;
} while (false);
$l5 = $l5;
$l6 = $l8;
} while (false);
$l7 = 0;
} while (false);
$l10 = $l6;
$l5 = $l5;
$t14 = $l7;
if ($t14) { break 4; }
do {
$t15 = $l8;
if ($t15) { break 1; }
$l7 = 0;
break 9;
} while (false);
$l6 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t16 = ($l6 === 0);
if ($t16) { break 7; }
__copy($__astroPHP_M, $l5, $l9, $l6);
break 7;
} while (false);
$l7 = $l8;
$t17 = $l6 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l6 = unpack('V', $__astroPHP_M, $t17)[1];
} while (false);
$l5 = 4294967295;
break 7;
} while (false);
do {
do {
$t18 = $l1 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = (($l5 === 4294967294)) ? (unpack('V', $__astroPHP_M, $t18)[1]) : $l1;
$t19 = $l5; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ((unpack('V', $__astroPHP_M, $t19)[1]) === 4294967295);
if ($t20) { break 1; }
$t21 = $l5 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
break 2;
} while (false);
$t22 = $l5 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l5 = unpack('V', $__astroPHP_M, $t22)[1];
} while (false);
$l5 = ((($l5 + $l2) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l8 = (($l5 < $l2)) ? 4294967295 : $l5;
$t23 = ($l8 > 1073741823);
if ($t23) { break 2; }
$l9 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t24 = ($l9 > 2147483644);
if ($t24) { break 2; }
C87::f87();
$l6 = $l9;
$l5 = 4;
$l7 = 1;
$t25 = C83::f83($l9, 4);
$l9 = $t25;
$t26 = ($l9 === 0);
if ($t26) { break 3; }
$l6 = $l9;
$l5 = $l8;
$l7 = 0;
break 3;
} while (false);
C1851::f1851($l10, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
$l7 = 1;
} while (false);
$l5 = $l5;
$l6 = $l6;
do {
$t27 = $l7;
if ($t27) { break 1; }
$t28 = $l4 + 12; $t29 = 0; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l4 + 8; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 4; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
do {
$t34 = ($l2 <= $l5);
if ($t34) { break 1; }
C975::f975(($l4 + 4) & 0xFFFFFFFF, 0, $l2, 4, 4);
} while (false);
$t35 = $l4 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l7 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l4 + 12; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l5 = unpack('V', $__astroPHP_M, $t36)[1];
$l6 = ($l7 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
$t37 = ($l2 !== 1);
if ($t37) { break 1; }
$l5 = $l5;
$l6 = $l6;
break 2;
} while (false);
do {
$l8 = ((($l2 << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t38 = ($l8 === 0);
if ($t38) { break 1; }
__fill($__astroPHP_M, $l6, 0, $l8);
} while (false);
$l6 = ($l5 + $l2) & 0xFFFFFFFF;
$l5 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l6 = ((($l7 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
} while (false);
$t39 = $l6; $t40 = 0; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l8 = ($l5 + 1) & 0xFFFFFFFF;
$t41 = $l4 + 12; $t42 = $l8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
do {
do {
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l1; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l5 = (((unpack('V', $__astroPHP_M, $t44)[1]) === 4294967294)) ? (unpack('V', $__astroPHP_M, $t43)[1]) : $l1;
$t45 = $l5; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ((unpack('V', $__astroPHP_M, $t45)[1]) === 4294967295);
if ($t46) { break 1; }
$t47 = $l5 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l6 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l5 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l7 = unpack('V', $__astroPHP_M, $t48)[1];
break 2;
} while (false);
$l6 = 0;
$l7 = 4;
$t49 = $l5 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ((unpack('V', $__astroPHP_M, $t49)[1]) !== 1);
if ($t50) { break 1; }
$l6 = 1;
$l7 = ($l5 + 8) & 0xFFFFFFFF;
} while (false);
$l7 = $l7;
do {
$l5 = $l6;
$t51 = $l4 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l5 <= (((unpack('V', $__astroPHP_M, $t51)[1]) - $l8) & 0xFFFFFFFF));
if ($t52) { break 1; }
C975::f975(($l4 + 4) & 0xFFFFFFFF, $l8, $l5, 4, 4);
} while (false);
$t53 = $l4 + 12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l6 = unpack('V', $__astroPHP_M, $t53)[1];
do {
$t54 = ($l5 === 0);
if ($t54) { break 1; }
$l8 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t55 = ($l8 === 0);
if ($t55) { break 1; }
$t56 = $l4 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t56)[1]) + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l7, $l8);
} while (false);
$t57 = $l4 + 12; $t58 = ($l6 + $l5) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3 & 255;
if ($t59) { break 5; }
$t60 = $l4 + 12; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l0 + 8; $t62 = unpack('V', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l4 + 4; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l0; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
break 6;
} while (false);
C1851::f1851($l5, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l8;
} while (false);
$l6 = $l5;
$l5 = $l10;
} while (false);
$t66 = $l4 + 12; $t67 = $l7; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l4 + 8; $t69 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l4 + 4; $t71 = $l5; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l3 & 255;
if ($t72) { break 1; }
$t73 = $l4 + 12; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l0 + 8; $t75 = unpack('V', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l4 + 4; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l0; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
break 3;
} while (false);
do {
do {
$t79 = $l4 + 4; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = ((unpack('V', $__astroPHP_M, $t79)[1]) === 4294967295);
if ($t80) { break 1; }
$t81 = $l4 + 12; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = $l4 + 8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l6 = unpack('V', $__astroPHP_M, $t82)[1];
break 2;
} while (false);
$l5 = 0;
$l6 = 4;
$t83 = $l4 + 8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = ((unpack('V', $__astroPHP_M, $t83)[1]) !== 1);
if ($t84) { break 1; }
$l5 = 1;
$l6 = ($l4 + 12) & 0xFFFFFFFF;
} while (false);
$l8 = $l6;
do {
do {
$l5 = $l5;
$t85 = ($l2 > $l5);
if ($t85) { break 1; }
$l7 = 0;
do {
$t86 = ($l2 === $l5);
if ($t86) { break 1; }
$l9 = $l3 & 31;
$l10 = ((0 - $l3) & 0xFFFFFFFF) & 31;
$l3 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ((($l5 << (2 & 31)) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF;
$l6 = 0;
$l3 = ($l8 + $l3) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$t87 = $l3; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l7 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l3; $t89 = (($l7 << ($l9 & 31)) & 0xFFFFFFFF) | $l6; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$l8 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l5 = $l8;
$l7 = $l7 >> ($l10 & 31);
$l6 = $l7;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l7 = $l7;
$t90 = $l8;
if ($t90) { continue 1; }
break;
}
} while (false);
do {
$l3 = $l7;
$t91 = ($l3 === 0);
if ($t91) { break 1; }
do {
$t92 = $l4 + 4; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l6 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = ($l6 === 4294967295);
if ($t93) { break 1; }
do {
$t94 = $l4 + 12; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l5 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ($l5 !== $l6);
if ($t95) { break 1; }
C976::f976(($l4 + 4) & 0xFFFFFFFF);
} while (false);
$t96 = $l4 + 8; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = (((unpack('V', $__astroPHP_M, $t96)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t98 = $l3; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l4 + 12; $t100 = ($l5 + 1) & 0xFFFFFFFF; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
break 2;
} while (false);
do {
$t101 = $l4 + 8; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$t102 = ((unpack('V', $__astroPHP_M, $t101)[1]) !== 1);
if ($t102) { break 1; }
$t103 = $l4 + 12; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l8 = unpack('V', $__astroPHP_M, $t103)[1];
C87::f87();
$t104 = C83::f83(8, 4);
$l5 = $t104;
$l7 = ($l5) ? 2 : 4;
$l6 = ($l5) ? $l5 : 8;
$t105 = ($l5 === 0);
if ($t105) { break 4; }
$t106 = $l6 + 4; $t107 = $l3; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l6; $t109 = $l8; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l4 + 12; $t111 = 2; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l4 + 8; $t113 = $l6; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l4 + 4; $t115 = $l7; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
break 2;
} while (false);
$t116 = $l4 + 12; $t117 = $l3; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l4 + 8; $t119 = 1; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
} while (false);
$t120 = $l4 + 12; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = $l0 + 8; $t122 = unpack('V', $__astroPHP_M, $t120)[1]; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$t123 = $l4 + 4; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l0; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l2;
if ($t126) { break 3; }
break 4;
} while (false);
C1872::f1872($l2, $l5, $l5, 1105948);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l7, $l6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t127 = $l1; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l3 = unpack('V', $__astroPHP_M, $t127)[1];
$t128 = ($l3 === 4294967294);
if ($t128) { break 1; }
$t129 = ($l3 === 4294967295);
if ($t129) { break 1; }
$t130 = ($l3 === 0);
if ($t130) { break 1; }
$t131 = $l1 + 4; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
C84::f84(unpack('V', $__astroPHP_M, $t131)[1], ($l3 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
