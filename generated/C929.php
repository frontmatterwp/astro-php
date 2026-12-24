<?php
namespace AstroPHP\Internal\Generated;
final class C929 {
public static function f929($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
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
$l7 = ($__astroPHP_G0 - 1104) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l5; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 5; } elseif ($t1 === 7) { break 5; } else { break 5; }
} while (false);
$t2 = $l5 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l8 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 === 0);
if ($t4) { break 4; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t5 = $l8 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C929::f929($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l9 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l9;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t6 = $l9;
if ($t6) { continue 1; }
break 5;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = $l5 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l8 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l8 + 24; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l5 === 0);
if ($t9) { break 3; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t10 = $l8 + 20; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l8 = unpack('V', $__astroPHP_M, $t10)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C929::f929($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l9 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l9;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t11 = $l9;
if ($t11) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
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
$t12 = $l5 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l5 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l5 + 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) + 4294967285) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 12; } elseif ($t14 === 2) { break 12; } elseif ($t14 === 3) { break 12; } elseif ($t14 === 4) { break 2; } elseif ($t14 === 5) { break 12; } elseif ($t14 === 6) { break 12; } elseif ($t14 === 7) { break 3; } elseif ($t14 === 8) { break 8; } elseif ($t14 === 9) { break 12; } elseif ($t14 === 10) { break 4; } elseif ($t14 === 11) { break 12; } elseif ($t14 === 12) { break 12; } elseif ($t14 === 13) { break 5; } elseif ($t14 === 14) { break 12; } elseif ($t14 === 15) { break 12; } elseif ($t14 === 16) { break 12; } elseif ($t14 === 17) { break 12; } elseif ($t14 === 18) { break 12; } elseif ($t14 === 19) { break 12; } elseif ($t14 === 20) { break 12; } elseif ($t14 === 21) { break 6; } elseif ($t14 === 22) { break 7; } else { break 12; }
} while (false);
$t15 = $l5 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (unpack('V', $__astroPHP_M, $t15)[1]) + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
C930::f930($l0, $l1, $l2, $l3, $l4, unpack('V', $__astroPHP_M, $t16)[1], $l6);
break 11;
} while (false);
$t17 = $l5 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l8 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l8 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l5 === 0);
if ($t19) { break 10; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t20 = $l8 + 20; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C931::f931($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l9 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l9;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t21 = $l9;
if ($t21) { continue 1; }
break 11;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t22 = $l5 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l5 = unpack('V', $__astroPHP_M, $t22)[1];
C932::f932($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
C932::f932($l0, $l1, $l2, $l3, $l4, ($l5 + 24) & 0xFFFFFFFF, $l6);
break 9;
} while (false);
$t23 = $l5 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l5 = unpack('V', $__astroPHP_M, $t23)[1];
C932::f932($l0, $l1, $l2, $l3, $l4, ($l5 + 8) & 0xFFFFFFFF, $l6);
C932::f932($l0, $l1, $l2, $l3, $l4, ($l5 + 16) & 0xFFFFFFFF, $l6);
break 8;
} while (false);
$t24 = $l5 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l5 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l5 + 8; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ((ord($__astroPHP_M[$t25])) + 4294967264) & 0xFFFFFFFF;
if ($t26 === 0) { break 4; } elseif ($t26 === 1) { break 5; } else { break 7; }
} while (false);
$t27 = $l5 + 12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l8 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l8 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l5 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l5 === 0);
if ($t29) { break 6; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t30 = $l8 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l8 = unpack('V', $__astroPHP_M, $t30)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C929::f929($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l9 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l9;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t31 = $l9;
if ($t31) { continue 1; }
break 7;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l5 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l8 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l8 + 24; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l5 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l5 === 0);
if ($t34) { break 5; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t35 = $l8 + 20; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l8 = unpack('V', $__astroPHP_M, $t35)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C929::f929($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l9 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l9;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t36 = $l9;
if ($t36) { continue 1; }
break 6;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = $l5 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = (unpack('V', $__astroPHP_M, $t37)[1]) + 52; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l5 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l5 === 0);
if ($t39) { break 4; }
C930::f930($l0, $l1, $l2, $l3, $l4, $l5, $l6);
break 4;
} while (false);
$t40 = $l5 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l8 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l8 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l5 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l5 === 0);
if ($t42) { break 3; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t43 = $l8 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l8 = unpack('V', $__astroPHP_M, $t43)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C929::f929($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l9 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l9;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t44 = $l9;
if ($t44) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t45 = $l5 + 12; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l8 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l8 + 24; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l5 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l5 === 0);
if ($t47) { break 2; }
$l5 = ($l5 << (3 & 31)) & 0xFFFFFFFF;
$t48 = $l8 + 20; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l8 = unpack('V', $__astroPHP_M, $t48)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l8;
C929::f929($l0, $l1, $l2, $l3, $l4, $l8, $l6);
$l9 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l5 = $l9;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$t49 = $l9;
if ($t49) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t50 = $l5 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l8 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l8 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l9 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l8 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l5 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = ($l9 <= $l5);
if ($t53) { break 1; }
$t54 = ($l9 > $l2);
if ($t54) { break 2; }
do {
$t55 = ($l5 === $l2);
if ($t55) { break 1; }
do {
$t56 = ($l5 === 0);
if ($t56) { break 1; }
$t57 = (($l1 + $l5) & 0xFFFFFFFF); if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$t58 = (__s32((__s8_32(ord($__astroPHP_M[$t57])))) <= __s32(4294967231));
if ($t58) { break 4; }
} while (false);
$t59 = ($l9 === $l2);
if ($t59) { break 1; }
$t60 = (($l1 + $l9) & 0xFFFFFFFF); if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$t61 = (__s32((__s8_32(ord($__astroPHP_M[$t60])))) <= __s32(4294967231));
if ($t61) { break 3; }
} while (false);
$t62 = $l7 + 16; $t63 = ($l9 - $l5) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l7 + 12; $t65 = ($l1 + $l5) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C1756::f1756(($l7 + 20) & 0xFFFFFFFF, 1094480, 1, $l5);
$t66 = $l7 + 44; $t67 = 14; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l7 + 36; $t69 = 26; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l7 + 40; $t71 = ($l7 + 12) & 0xFFFFFFFF; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l7 + 32; $t73 = ($l7 + 20) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
C1858::f1858(($l7 + 924) & 0xFFFFFFFF, 1048702, ($l7 + 32) & 0xFFFFFFFF);
do {
do {
$t74 = $l7 + 932; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l2 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l0 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l5 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l5 + 16; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l9 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = ($l2 <= $l9);
if ($t77) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l9 = ($l9 - $l2) & 0xFFFFFFFF;
$t78 = $l5; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ($l9 < (unpack('V', $__astroPHP_M, $t78)[1]));
if ($t79) { break 1; }
$t80 = $l5 + 16; $t81 = $l9; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$l1 = $l9;
} while (false);
$t82 = $l7 + 928; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l9 = unpack('V', $__astroPHP_M, $t82)[1];
$l5 = $l1;
$l1 = $l5;
do {
$t83 = $l5;
if ($t83) { break 1; }
$t84 = C1786::f1786($l0, 1, $l2);
$l1 = $t84;
} while (false);
$l5 = $l1;
$t85 = ($l5 === 0);
if ($t85) { break 3; }
do {
$t86 = ($l2 === 0);
if ($t86) { break 1; }
__copy($__astroPHP_M, $l5, $l9, $l2);
} while (false);
$l9 = ($l7 + 756) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
C132::f132(($l7 + 924) & 0xFFFFFFFF);
C106::f106(($l7 + 924) & 0xFFFFFFFF);
$t87 = 0 + 1079168; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$l11 = unpack('P', $__astroPHP_M, $t87)[1];
$t88 = $l7 + 888; $t89 = $l11; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = 0 + 1079160; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$l12 = unpack('P', $__astroPHP_M, $t90)[1];
$t91 = $l7 + 880; $t92 = $l12; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l7 + 896; $t94 = $l12; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l7 + 904; $t96 = $l11; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
__st64($__astroPHP_M, $t95, $t96);
$l1 = ($l3 & 16711680) ? 4278255873 : 4278190337;
$t97 = C1584::f1584($l1);
$l3 = ($t97) ? 65 : 1;
$t98 = C1750::f1750($l1);
$l3 = ($t98) ? ($l3 | 4) : $l3;
do {
do {
$t99 = $l4 & 256;
if ($t99) { break 1; }
$t100 = C1746::f1746($l1);
$t101 = $t100;
if ($t101) { break 1; }
$l3 = $l3;
break 2;
} while (false);
$l3 = $l3 | 8;
} while (false);
C1731::f1731(($l7 + 964) & 0xFFFFFFFF, $l0);
$t102 = $l7 + 104; $t103 = 256; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
$t104 = $l7 + 96; $t105 = 0; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l7 + 960; $t107 = $l1; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l7 + 956; $t109 = $l0; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l7 + 952; $t111 = $l0; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l7 + 948; $t113 = 0; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l7 + 940; $t115 = 4; if ($t114 < 0 || $t114 + 8 > $__astroPHP_N) __oob($t114);
__st64($__astroPHP_M, $t114, $t115);
$t116 = $l7 + 936; $t117 = $l0; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l7 + 932; $t119 = 0; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l7 + 924; $t121 = 4; if ($t120 < 0 || $t120 + 8 > $__astroPHP_N) __oob($t120);
__st64($__astroPHP_M, $t120, $t121);
$t122 = $l7 + 388; $t123 = $l4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l7 + 72; $t125 = 0; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l7 + 76; $t127 = $l0; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
$l10 = (int)((__s32($l2) < __s32(0)));
$l4 = ($l10) ? 1059993 : $l5;
$t128 = $l7 + 80; $t129 = $l4; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$__astroPHP_M[$t128] = chr($t129 & 255); $__astroPHP_M[$t128 + 1] = chr(($t129 >> 8) & 255); $__astroPHP_M[$t128 + 2] = chr(($t129 >> 16) & 255); $__astroPHP_M[$t128 + 3] = chr(($t129 >> 24) & 255);
$t130 = $l7 + 88; $t131 = $l4; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255); $__astroPHP_M[$t130 + 1] = chr(($t131 >> 8) & 255); $__astroPHP_M[$t130 + 2] = chr(($t131 >> 16) & 255); $__astroPHP_M[$t130 + 3] = chr(($t131 >> 24) & 255);
$t132 = $l7 + 240; $t133 = 1; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255);
$t134 = $l7 + 244; $t135 = $l1; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l7 + 248; $t137 = $l0; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l7 + 572; $t139 = $l1; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l7 + 252; $t141 = 0; if ($t140 < 0 || $t140 + 2 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255);
$t142 = $l7 + 64; $t143 = 16; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
__st64($__astroPHP_M, $t142, $t143);
$t144 = $l7 + 184; $t145 = 17179869184; if ($t144 < 0 || $t144 + 8 > $__astroPHP_N) __oob($t144);
__st64($__astroPHP_M, $t144, $t145);
$t146 = $l7 + 192; $t147 = 0; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l7 + 200; $t149 = 4; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l7 + 208; $t151 = 17179869184; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
__st64($__astroPHP_M, $t150, $t151);
$t152 = $l7 + 216; $t153 = 0; if ($t152 < 0 || $t152 + 8 > $__astroPHP_N) __oob($t152);
__st64($__astroPHP_M, $t152, $t153);
$t154 = $l7 + 224; $t155 = 4; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
__st64($__astroPHP_M, $t154, $t155);
$t156 = $l7 + 232; $t157 = 1103806595072; if ($t156 < 0 || $t156 + 8 > $__astroPHP_N) __oob($t156);
__st64($__astroPHP_M, $t156, $t157);
$t158 = $l7 + 880; if ($t158 < 0 || $t158 + 8 > $__astroPHP_N) __oob($t158);
$t159 = $l7 + 32; $t160 = unpack('P', $__astroPHP_M, $t158)[1]; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
__st64($__astroPHP_M, $t159, $t160);
$t161 = $l7 + 888; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
$t162 = $l7 + 40; $t163 = unpack('P', $__astroPHP_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
__st64($__astroPHP_M, $t162, $t163);
$t164 = $l7 + 896; if ($t164 < 0 || $t164 + 8 > $__astroPHP_N) __oob($t164);
$t165 = $l7 + 48; $t166 = unpack('P', $__astroPHP_M, $t164)[1]; if ($t165 < 0 || $t165 + 8 > $__astroPHP_N) __oob($t165);
__st64($__astroPHP_M, $t165, $t166);
$t167 = $l7 + 904; if ($t167 < 0 || $t167 + 8 > $__astroPHP_N) __oob($t167);
$t168 = $l7 + 56; $t169 = unpack('P', $__astroPHP_M, $t167)[1]; if ($t168 < 0 || $t168 + 8 > $__astroPHP_N) __oob($t168);
__st64($__astroPHP_M, $t168, $t169);
$l4 = ($l4 + (($l10) ? 1 : $l2)) & 0xFFFFFFFF;
$t170 = $l7 + 84; $t171 = $l4; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$l1 = ($l4 + 4294967264) & 0xFFFFFFFF;
$t172 = $l7 + 92; $t173 = (($l1 > $l4)) ? 0 : $l1; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255); $__astroPHP_M[$t172 + 1] = chr(($t173 >> 8) & 255); $__astroPHP_M[$t172 + 2] = chr(($t173 >> 16) & 255); $__astroPHP_M[$t172 + 3] = chr(($t173 >> 24) & 255);
$t174 = $l7 + 168; $t175 = 2; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l7 + 368; $t177 = 4; if ($t176 < 0 || $t176 + 8 > $__astroPHP_N) __oob($t176);
__st64($__astroPHP_M, $t176, $t177);
$t178 = $l7 + 360; $t179 = 0; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
__st64($__astroPHP_M, $t178, $t179);
$t180 = $l7 + 352; $t181 = 17179869184; if ($t180 < 0 || $t180 + 8 > $__astroPHP_N) __oob($t180);
__st64($__astroPHP_M, $t180, $t181);
$t182 = $l7 + 340; $t183 = $l2; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l7 + 336; $t185 = $l5; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l7 + 580; $t187 = 0; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l7 + 344; $t189 = 0; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l7 + 320; $t191 = 0; if ($t190 < 0 || $t190 + 8 > $__astroPHP_N) __oob($t190);
__st64($__astroPHP_M, $t190, $t191);
$t192 = $l7 + 328; $t193 = 0; if ($t192 < 0 || $t192 + 8 > $__astroPHP_N) __oob($t192);
__st64($__astroPHP_M, $t192, $t193);
$t194 = $l7 + 264; $t195 = 0; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255); $__astroPHP_M[$t194 + 1] = chr(($t195 >> 8) & 255); $__astroPHP_M[$t194 + 2] = chr(($t195 >> 16) & 255); $__astroPHP_M[$t194 + 3] = chr(($t195 >> 24) & 255);
$t196 = $l7 + 256; $t197 = 68719476736; if ($t196 < 0 || $t196 + 8 > $__astroPHP_N) __oob($t196);
__st64($__astroPHP_M, $t196, $t197);
$t198 = 0 + 1079160; if ($t198 < 0 || $t198 + 8 > $__astroPHP_N) __oob($t198);
$l11 = unpack('P', $__astroPHP_M, $t198)[1];
$t199 = $l7 + 268; $t200 = $l11; if ($t199 < 0 || $t199 + 8 > $__astroPHP_N) __oob($t199);
__st64($__astroPHP_M, $t199, $t200);
$t201 = 0 + 1079168; if ($t201 < 0 || $t201 + 8 > $__astroPHP_N) __oob($t201);
$l12 = unpack('P', $__astroPHP_M, $t201)[1];
$t202 = $l7 + 276; $t203 = $l12; if ($t202 < 0 || $t202 + 8 > $__astroPHP_N) __oob($t202);
__st64($__astroPHP_M, $t202, $t203);
$t204 = $l7 + 284; $t205 = $l11; if ($t204 < 0 || $t204 + 8 > $__astroPHP_N) __oob($t204);
__st64($__astroPHP_M, $t204, $t205);
$t206 = $l7 + 292; $t207 = $l12; if ($t206 < 0 || $t206 + 8 > $__astroPHP_N) __oob($t206);
__st64($__astroPHP_M, $t206, $t207);
$t208 = $l7 + 316; $t209 = 0; if ($t208 < 0 || $t208 + 1 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255);
$t210 = $l7 + 585; $t211 = $l3; if ($t210 < 0 || $t210 + 1 > $__astroPHP_N) __oob($t210);
$__astroPHP_M[$t210] = chr($t211 & 255);
$t212 = $l7 + 576; $t213 = $l0; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$__astroPHP_M[$t212] = chr($t213 & 255); $__astroPHP_M[$t212 + 1] = chr(($t213 >> 8) & 255); $__astroPHP_M[$t212 + 2] = chr(($t213 >> 16) & 255); $__astroPHP_M[$t212 + 3] = chr(($t213 >> 24) & 255);
$t214 = $l7 + 308; $t215 = $l12; if ($t214 < 0 || $t214 + 8 > $__astroPHP_N) __oob($t214);
__st64($__astroPHP_M, $t214, $t215);
$t216 = $l7 + 300; $t217 = $l11; if ($t216 < 0 || $t216 + 8 > $__astroPHP_N) __oob($t216);
__st64($__astroPHP_M, $t216, $t217);
__copy($__astroPHP_M, ($l7 + 392) & 0xFFFFFFFF, ($l7 + 924) & 0xFFFFFFFF, 180);
$t218 = $l7 + 384; $t219 = 0; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
$t220 = $l7 + 376; $t221 = 17179869184; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
__st64($__astroPHP_M, $t220, $t221);
$t222 = $l7 + 584; $t223 = 1; if ($t222 < 0 || $t222 + 1 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255);
C863::f863(($l7 + 604) & 0xFFFFFFFF, ($l7 + 32) & 0xFFFFFFFF);
__copy($__astroPHP_M, $l8, $l9, 96);
$t224 = $l7 + 608; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$l2 = unpack('V', $__astroPHP_M, $t224)[1];
$t225 = $l7 + 604; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$l4 = unpack('V', $__astroPHP_M, $t225)[1];
do {
$t226 = $l7 + 612; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$l0 = unpack('V', $__astroPHP_M, $t226)[1];
$t227 = $l6; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$t228 = $l6 + 8; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$l1 = unpack('V', $__astroPHP_M, $t228)[1];
$t229 = ($l0 <= (((unpack('V', $__astroPHP_M, $t227)[1]) - $l1) & 0xFFFFFFFF));
if ($t229) { break 1; }
C1776::f1776($l6, $l1, $l0, 4, 4);
} while (false);
do {
$t230 = ($l0 === 0);
if ($t230) { break 1; }
$l1 = ($l0 << (2 & 31)) & 0xFFFFFFFF;
$t231 = ($l1 === 0);
if ($t231) { break 1; }
$t232 = $l6 + 4; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$t233 = $l6 + 8; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t232)[1]) + (((unpack('V', $__astroPHP_M, $t233)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l2, $l1);
} while (false);
$t234 = $l6 + 8; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$t235 = $l6 + 8; $t236 = ((unpack('V', $__astroPHP_M, $t234)[1]) + $l0) & 0xFFFFFFFF; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$__astroPHP_M[$t235] = chr($t236 & 255); $__astroPHP_M[$t235 + 1] = chr(($t236 >> 8) & 255); $__astroPHP_M[$t235 + 2] = chr(($t236 >> 16) & 255); $__astroPHP_M[$t235 + 3] = chr(($t236 >> 24) & 255);
$t237 = $l7 + 928; $t238 = $l2; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$__astroPHP_M[$t237] = chr($t238 & 255); $__astroPHP_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroPHP_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroPHP_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$t239 = $l7 + 924; $t240 = $l4; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255); $__astroPHP_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroPHP_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroPHP_M[$t239 + 3] = chr(($t240 >> 24) & 255);
C112::f112(($l7 + 924) & 0xFFFFFFFF, 4, 4);
do {
$t241 = $l7 + 856; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$l0 = unpack('V', $__astroPHP_M, $t241)[1];
$t242 = ($l0 === 0);
if ($t242) { break 1; }
$t243 = $l7 + 852; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
C84::f84(unpack('V', $__astroPHP_M, $t243)[1], ($l0 << (3 & 31)) & 0xFFFFFFFF, 4);
} while (false);
C132::f132(($l7 + 20) & 0xFFFFFFFF);
C106::f106(($l7 + 20) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l7 + 1104) & 0xFFFFFFFF;
return;
} while (false);
C1898::f1898($l1, $l2, $l5, $l9, 1094564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
