<?php
namespace AstroPHP\Internal\Generated;
final class C1026 {
public static function f1026($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
do {
$t0 = ((($l3 + 4294967294) & 0xFFFFFFFF) >= 35);
if ($t0) { break 1; }
$t1 = $l4 + 20; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 20; $t4 = 43; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
do {
do {
$t5 = C1775::f1775($l1, $l2, ($l4 + 20) & 0xFFFFFFFF, 1);
$t6 = $t5;
if ($t6) { break 1; }
$l2 = $l2;
$l1 = $l1;
break 2;
} while (false);
$t7 = $l4 + 20; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 20; $t10 = 43; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$l5 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l1 + 1) & 0xFFFFFFFF;
$t11 = C1775::f1775($l6, $l5, ($l4 + 20) & 0xFFFFFFFF, 1);
$l7 = $t11;
$l2 = ($l7) ? $l2 : $l5;
$l1 = ($l7) ? $l1 : $l6;
} while (false);
$l1 = $l1;
$l2 = $l2;
$t12 = ($l2 === 0);
if ($t12) { break 2; }
$t13 = $l4 + 20; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 20; $t16 = 95; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
do {
do {
$t17 = C1775::f1775($l1, $l2, ($l4 + 20) & 0xFFFFFFFF, 1);
$t18 = $t17;
if ($t18) { break 1; }
$l6 = 0;
$l7 = 1;
do {
$t19 = (__s32($l2) < __s32(0));
if ($t19) { break 1; }
C87::f87();
do {
$t20 = C83::f83($l2, 1);
$l5 = $t20;
$t21 = $l5;
if ($t21) { break 1; }
$l5 = $l2;
$l6 = 1;
$l7 = 1;
break 2;
} while (false);
$l5 = $l5;
$l6 = $l2;
$l7 = 0;
} while (false);
$l6 = $l6;
$l5 = $l5;
$t22 = $l7;
if ($t22) { break 2; }
$t23 = $l4 + 12; $t24 = 0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l4 + 8; $t26 = $l5; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l4 + 4; $t28 = $l6; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l2 = $l2;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l2;
$l7 = $l1;
$t29 = $l7; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l1 = ord($__astroPHP_M[$t29]);
$l5 = ($l1 + 4294967248) & 0xFFFFFFFF;
$l2 = $l5;
do {
do {
$t30 = (($l5 & 255) < 10);
if ($t30) { break 1; }
do {
$t31 = (((($l1 + 4294967199) & 0xFFFFFFFF) & 255) < 26);
if ($t31) { break 1; }
do {
$t32 = (((($l1 + 4294967231) & 0xFFFFFFFF) & 255) < 26);
if ($t32) { break 1; }
$l2 = 255;
$t33 = (($l1 & 255) !== 95);
if ($t33) { break 3; }
break 4;
} while (false);
$l2 = ($l1 + 4294967241) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = ($l1 + 4294967209) & 0xFFFFFFFF;
} while (false);
do {
$l1 = $l2;
$t34 = (($l1 & 255) < ($l3 & 255));
if ($t34) { break 1; }
$t35 = $l0; $t36 = 4294967294; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0 + 4; $t38 = 1; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255);
$t39 = $l4 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l2 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l2 === 0);
if ($t40) { break 9; }
$t41 = $l4 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
C84::f84(unpack('V', $__astroPHP_M, $t41)[1], $l2, 1);
break 9;
} while (false);
do {
$t42 = $l4 + 12; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l2 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l4 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l2 !== (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C1856::f1856(($l4 + 4) & 0xFFFFFFFF);
} while (false);
$t45 = $l4 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (((unpack('V', $__astroPHP_M, $t45)[1]) + $l2) & 0xFFFFFFFF); $t47 = $l1; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l4 + 12; $t49 = ($l2 + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
$l5 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l2 = $l5;
$l1 = ($l7 + 1) & 0xFFFFFFFF;
$t50 = ($l5 === 0);
if ($t50) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = $l0; $t52 = 4294967294; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l0 + 4; $t54 = 1; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
break 5;
} while (false);
C1851::f1851($l6, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1106108, 63, 1110748);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = $l0; $t56 = 4294967294; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l0 + 4; $t58 = 0; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
break 2;
} while (false);
do {
do {
$t59 = ((__popcnt($l3)) === 1);
if ($t59) { break 1; }
$t60 = $l4 + 8; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l4 + 12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
C991::f991(($l4 + 36) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t60)[1], unpack('V', $__astroPHP_M, $t61)[1], $l3);
break 2;
} while (false);
$t62 = $l4 + 8; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l5 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = $l4 + 12; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l8 = unpack('V', $__astroPHP_M, $t63)[1];
$l9 = ($l5 + $l8) & 0xFFFFFFFF;
$l10 = __clz32($l3);
$l2 = 0;
do {
do {
do {
$l1 = $l8 >> (1 & 31);
$t64 = $l1;
if ($t64 === 0) { break 3; } elseif ($t64 === 1) { break 2; } else { break 1; }
} while (false);
$l11 = $l1 & 2147483646;
$l1 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l1;
$l7 = ($l5 + $l6) & 0xFFFFFFFF;
$t65 = $l7; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$l3 = ord($__astroPHP_M[$t65]);
$l2 = $l2;
$l1 = ($l5 + $l2) & 0xFFFFFFFF;
$t66 = $l1; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$t67 = $l7; $t68 = ord($__astroPHP_M[$t66]); if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l1; $t70 = $l3; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255);
$l7 = ($l9 + ($l2 ^ 4294967294)) & 0xFFFFFFFF;
$t71 = $l7; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$l3 = ord($__astroPHP_M[$t71]);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t72 = $l1; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$t73 = $l7; $t74 = ord($__astroPHP_M[$t72]); if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255);
$t75 = $l1; $t76 = $l3; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255);
$l1 = ($l6 + 4294967294) & 0xFFFFFFFF;
$l6 = ($l2 + 2) & 0xFFFFFFFF;
$l2 = $l6;
$t77 = ($l11 !== $l6);
if ($t77) { continue 1; }
break;
}
$l2 = $l6;
$t78 = (($l8 & 2) === 0);
if ($t78) { break 2; }
} while (false);
$l2 = $l2;
$l1 = ($l5 + $l2) & 0xFFFFFFFF;
$t79 = $l1; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$l5 = ord($__astroPHP_M[$t79]);
$l2 = ($l9 + ($l2 ^ 4294967295)) & 0xFFFFFFFF;
$t80 = $l2; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$t81 = $l1; $t82 = ord($__astroPHP_M[$t80]); if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$t83 = $l2; $t84 = $l5; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255);
} while (false);
do {
do {
$t85 = ($l10 === 31);
if ($t85) { break 1; }
$t86 = $l4 + 12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l1 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = $l4 + 8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l5 = unpack('V', $__astroPHP_M, $t87)[1];
do {
$l2 = (31 - $l10) & 0xFFFFFFFF;
$l6 = __divu(32, ($l2 & 255));
$t88 = (((__mul32($l6, $l2)) & 255) !== 32);
if ($t88) { break 1; }
$t89 = $l4 + 19; $t90 = $l2; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$t91 = ($l2 >= 33);
if ($t91) { break 3; }
$t92 = $l4 + 28; $t93 = $l6; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l4 + 24; $t95 = $l1; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l4 + 20; $t97 = $l5; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l4 + 32; $t99 = ($l4 + 19) & 0xFFFFFFFF; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
C990::f990(($l4 + 36) & 0xFFFFFFFF, ($l4 + 20) & 0xFFFFFFFF);
C984::f984(($l4 + 36) & 0xFFFFFFFF);
break 4;
} while (false);
C992::f992(($l4 + 36) & 0xFFFFFFFF, $l5, $l1, $l2);
break 3;
} while (false);
C1910::f1910(1110764);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105417, 55, 1106156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t100 = $l4 + 44; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$t101 = $l0 + 8; $t102 = unpack('V', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l4 + 36; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l0; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l4 + 4; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l2 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = ($l2 === 0);
if ($t107) { break 1; }
$t108 = $l4 + 8; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
C84::f84(unpack('V', $__astroPHP_M, $t108)[1], $l2, 1);
} while (false);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
