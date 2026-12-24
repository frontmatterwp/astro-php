<?php
namespace AstroPHP\Internal\Generated;
final class C10 {
public static function f10($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l1 = $l1;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
do {
do {
do {
$l1 = $l1;
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = $l3;
if ($t1 === 0) { break 36; } elseif ($t1 === 1) { break 36; } elseif ($t1 === 2) { break 36; } elseif ($t1 === 3) { break 36; } elseif ($t1 === 4) { break 36; } elseif ($t1 === 5) { break 36; } elseif ($t1 === 6) { break 1; } elseif ($t1 === 7) { break 36; } elseif ($t1 === 8) { break 36; } elseif ($t1 === 9) { break 36; } elseif ($t1 === 10) { break 2; } elseif ($t1 === 11) { break 3; } elseif ($t1 === 12) { break 4; } elseif ($t1 === 13) { break 5; } elseif ($t1 === 14) { break 6; } elseif ($t1 === 15) { break 7; } elseif ($t1 === 16) { break 8; } elseif ($t1 === 17) { break 9; } elseif ($t1 === 18) { break 10; } elseif ($t1 === 19) { break 11; } elseif ($t1 === 20) { break 12; } elseif ($t1 === 21) { break 13; } elseif ($t1 === 22) { break 14; } elseif ($t1 === 23) { break 15; } elseif ($t1 === 24) { break 16; } elseif ($t1 === 25) { break 17; } elseif ($t1 === 26) { break 18; } elseif ($t1 === 27) { break 36; } elseif ($t1 === 28) { break 19; } elseif ($t1 === 29) { break 20; } elseif ($t1 === 30) { break 21; } elseif ($t1 === 31) { break 22; } elseif ($t1 === 32) { break 23; } elseif ($t1 === 33) { break 24; } elseif ($t1 === 34) { break 25; } elseif ($t1 === 35) { break 26; } elseif ($t1 === 36) { break 27; } elseif ($t1 === 37) { break 28; } elseif ($t1 === 38) { break 29; } elseif ($t1 === 39) { break 30; } elseif ($t1 === 40) { break 37; } elseif ($t1 === 41) { break 37; } elseif ($t1 === 42) { break 37; } elseif ($t1 === 43) { break 37; } elseif ($t1 === 44) { break 37; } elseif ($t1 === 45) { break 37; } elseif ($t1 === 46) { break 37; } elseif ($t1 === 47) { break 37; } elseif ($t1 === 48) { break 31; } elseif ($t1 === 49) { break 31; } elseif ($t1 === 50) { break 31; } else { break 36; }
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
C1615::f1615(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
C1615::f1615(($l2 + 8) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 35; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C10::f10($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t6 = $l4;
if ($t6) { continue 1; }
break 36;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
C1615::f1615(($l2 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t7)[1]) + 8) & 0xFFFFFFFF);
$t8 = $l2 + 28; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 34; }
$l3 = ($l1 << (4 & 31)) & 0xFFFFFFFF;
$t10 = $l2 + 24; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$l4 = $l1;
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l1 = $l3;
do {
do {
do {
do {
$l4 = $l4;
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l6 = ord($__astroPHP_M[$t11]);
$l3 = (int)(($l6 < 40));
$t12 = $l3;
if ($t12) { break 1; }
$t13 = ($l6 + 4294967248) & 0xFFFFFFFF;
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 1; } elseif ($t13 === 2) { break 1; } elseif ($t13 === 3) { break 40; } elseif ($t13 === 4) { break 40; } elseif ($t13 === 5) { break 40; } elseif ($t13 === 6) { break 40; } elseif ($t13 === 7) { break 40; } elseif ($t13 === 8) { break 40; } elseif ($t13 === 9) { break 40; } elseif ($t13 === 10) { break 40; } elseif ($t13 === 11) { break 40; } elseif ($t13 === 12) { break 40; } elseif ($t13 === 13) { break 40; } elseif ($t13 === 14) { break 40; } elseif ($t13 === 15) { break 40; } elseif ($t13 === 16) { break 2; } elseif ($t13 === 17) { break 4; } else { break 1; }
} while (false);
do {
do {
$t14 = $l3;
if ($t14) { break 1; }
$t15 = ((($l6 + 4294967248) & 0xFFFFFFFF) <= 2);
if ($t15) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = $l5;
} while (false);
$l5 = $l3;
$l3 = $l5;
$t16 = $l5;
if ($t16) { break 2; }
C1902::f1902(1060300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = (($l4 + 4) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l3 = ((unpack('V', $__astroPHP_M, $t17)[1]) + 8) & 0xFFFFFFFF;
} while (false);
C10::f10($l0, $l3);
} while (false);
$l5 = ($l1 + 4294967280) & 0xFFFFFFFF;
$l3 = $l5;
$l6 = ($l4 + 16) & 0xFFFFFFFF;
$l4 = $l6;
$l1 = (($l1 === 16)) ? 0 : $l6;
$t18 = $l5;
if ($t18) { continue 1; }
break 35;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = C1573::f1573($l1);
do {
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ($l3 === 0);
if ($t22) { break 1; }
C38::f38($l0, $l3);
} while (false);
$t23 = $l1 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
C17::f17($l0, unpack('V', $__astroPHP_M, $t23)[1]);
do {
$t24 = $l1 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l3 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l3 === 0);
if ($t25) { break 1; }
C11::f11($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$t26 = $l1 + 20; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l1 = unpack('V', $__astroPHP_M, $t26)[1];
C1615::f1615(($l2 + 40) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
C1615::f1615(($l2 + 32) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t27 = $l2 + 36; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = ($l1 === 0);
if ($t28) { break 33; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t29 = $l2 + 32; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = unpack('V', $__astroPHP_M, $t29)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C13::f13($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t30 = $l4;
if ($t30) { continue 1; }
break 34;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t31 = $l1 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 8; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$l3 = ord($__astroPHP_M[$t32]);
$t33 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t33) { break 1; }
C31::f31($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t34 = (($l3 & 62) !== 8);
if ($t34) { break 30; }
$t35 = $l1 + 12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l4 = unpack('V', $__astroPHP_M, $t35)[1];
do {
$t36 = (($l3 & 255) !== 8);
if ($t36) { break 1; }
C39::f39($l0, $l4);
break 2;
} while (false);
C40::f40($l0, $l4);
} while (false);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 28;
} while (false);
$t37 = $l1 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = ((unpack('V', $__astroPHP_M, $t37)[1]) + 8) & 0xFFFFFFFF;
continue 27;
} while (false);
$t38 = $l1 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l1 = unpack('V', $__astroPHP_M, $t38)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 26;
} while (false);
$t39 = $l1 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l1 = unpack('V', $__astroPHP_M, $t39)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t40 = $l1 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l3 === 0);
if ($t41) { break 1; }
C19::f19($l0, $l3);
} while (false);
C1615::f1615(($l2 + 48) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t42 = $l2 + 52; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l1 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = ($l1 === 0);
if ($t43) { break 29; }
$l3 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t44 = $l2 + 48; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l3;
$l1 = $l1;
$l3 = $l1;
do {
$t45 = $l1; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ((ord($__astroPHP_M[$t45])) !== 64);
if ($t46) { break 1; }
$t47 = (($l1 + 4) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l3 = ((unpack('V', $__astroPHP_M, $t47)[1]) + 8) & 0xFFFFFFFF;
} while (false);
C10::f10($l0, $l3);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l3 = $l4;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t48 = $l4;
if ($t48) { continue 1; }
break 30;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t49 = $l1 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l3 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = $l3 + 8; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$l1 = ord($__astroPHP_M[$t50]);
$t51 = ((($l1 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t51) { break 1; }
do {
do {
$t52 = $l1;
if ($t52 === 0) { break 1; } elseif ($t52 === 1) { break 2; } else { break 1; }
} while (false);
$t53 = $l3 + 12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l1 = unpack('V', $__astroPHP_M, $t53)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t54 = $l1 + 16; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l3 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ($l3 === 0);
if ($t55) { break 1; }
C19::f19($l0, $l3);
} while (false);
C26::f26($l0, ($l1 + 20) & 0xFFFFFFFF);
break 30;
} while (false);
$t56 = $l3 + 12; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l1 = ((unpack('V', $__astroPHP_M, $t56)[1]) + 8) & 0xFFFFFFFF;
continue 25;
} while (false);
$t57 = ($l1 <= 47);
if ($t57) { break 26; }
$t58 = $l3 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l3 = unpack('V', $__astroPHP_M, $t58)[1];
C10::f10($l0, ($l3 + 8) & 0xFFFFFFFF);
$t59 = ($l1 !== 48);
if ($t59) { break 28; }
$l1 = ($l3 + 16) & 0xFFFFFFFF;
continue 24;
} while (false);
$t60 = $l1 + 4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
C9::f9($l0, unpack('V', $__astroPHP_M, $t60)[1]);
break 27;
} while (false);
$t61 = $l1 + 4; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l1 = unpack('V', $__astroPHP_M, $t61)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
C10::f10($l0, ($l1 + 16) & 0xFFFFFFFF);
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 22;
} while (false);
$t62 = $l1 + 4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
C15::f15($l0, unpack('V', $__astroPHP_M, $t62)[1], $l1);
break 25;
} while (false);
$t63 = $l1 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l3 = unpack('V', $__astroPHP_M, $t63)[1];
C10::f10($l0, ($l3 + 8) & 0xFFFFFFFF);
$l1 = ($l3 + 16) & 0xFFFFFFFF;
$t64 = $l3 + 16; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$t65 = ((ord($__astroPHP_M[$t64])) !== 255);
if ($t65) { continue 20; }
break 24;
} while (false);
$t66 = $l1 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l1 = unpack('V', $__astroPHP_M, $t66)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 19;
} while (false);
$t67 = $l1 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l1 = unpack('V', $__astroPHP_M, $t67)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t68 = $l1 + 16; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l3 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = ($l3 === 0);
if ($t69) { break 1; }
C19::f19($l0, $l3);
} while (false);
C1615::f1615(($l2 + 56) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t70 = $l2 + 60; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l1 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = ($l1 === 0);
if ($t71) { break 22; }
$l3 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t72 = $l2 + 56; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l1 = unpack('V', $__astroPHP_M, $t72)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l3;
$l1 = $l1;
$l3 = $l1;
do {
$t73 = $l1; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$t74 = ((ord($__astroPHP_M[$t73])) !== 64);
if ($t74) { break 1; }
$t75 = (($l1 + 4) & 0xFFFFFFFF); if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l3 = ((unpack('V', $__astroPHP_M, $t75)[1]) + 8) & 0xFFFFFFFF;
} while (false);
C10::f10($l0, $l3);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l3 = $l4;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t76 = $l4;
if ($t76) { continue 1; }
break 23;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t77 = $l1 + 4; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
C1615::f1615(($l2 + 64) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t77)[1]) + 8) & 0xFFFFFFFF);
$t78 = $l2 + 68; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l1 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = ($l1 === 0);
if ($t79) { break 21; }
$l3 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t80 = $l2 + 64; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l1 = unpack('V', $__astroPHP_M, $t80)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
$l1 = $l1;
$t81 = (($l1 + 4) & 0xFFFFFFFF); if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
$l4 = ($l5 + 8) & 0xFFFFFFFF;
do {
do {
$t82 = $l1; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$t83 = ((ord($__astroPHP_M[$t82])) === 0);
if ($t83) { break 1; }
$l4 = $l4;
break 2;
} while (false);
C14::f14($l0, $l4);
$l4 = ($l5 + 16) & 0xFFFFFFFF;
} while (false);
C10::f10($l0, $l4);
$l4 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = $l4;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t84 = $l4;
if ($t84) { continue 1; }
break 22;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t85 = $l1 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l1 = ((unpack('V', $__astroPHP_M, $t85)[1]) + 8) & 0xFFFFFFFF;
continue 16;
} while (false);
$t86 = $l1 + 4; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
C1615::f1615(($l2 + 72) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t86)[1]) + 8) & 0xFFFFFFFF);
$t87 = $l2 + 76; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l1 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = ($l1 === 0);
if ($t88) { break 19; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t89 = $l2 + 72; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l3 = unpack('V', $__astroPHP_M, $t89)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C10::f10($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t90 = $l4;
if ($t90) { continue 1; }
break 20;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t91 = $l1 + 4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l1 = unpack('V', $__astroPHP_M, $t91)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t92 = $l1 + 16; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l3 = unpack('V', $__astroPHP_M, $t92)[1];
$t93 = ($l3 === 0);
if ($t93) { break 1; }
C19::f19($l0, $l3);
} while (false);
C1615::f1615(($l2 + 88) & 0xFFFFFFFF, ($l1 + 28) & 0xFFFFFFFF);
C1615::f1615(($l2 + 80) & 0xFFFFFFFF, ($l1 + 44) & 0xFFFFFFFF);
$t94 = $l2 + 84; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l1 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = ($l1 === 0);
if ($t95) { break 18; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t96 = $l2 + 80; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l3 = unpack('V', $__astroPHP_M, $t96)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C10::f10($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t97 = $l4;
if ($t97) { continue 1; }
break 19;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t98 = $l1 + 4; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l1 = ((unpack('V', $__astroPHP_M, $t98)[1]) + 8) & 0xFFFFFFFF;
continue 13;
} while (false);
$t99 = $l1 + 4; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
C31::f31($l0, ((unpack('V', $__astroPHP_M, $t99)[1]) + 8) & 0xFFFFFFFF);
break 16;
} while (false);
$t100 = $l1 + 4; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l3 = unpack('V', $__astroPHP_M, $t100)[1];
$l1 = ($l3 + 8) & 0xFFFFFFFF;
$t101 = $l3 + 8; if ($t101 < 0 || $t101 + 1 > $__astroPHP_N) __oob($t101);
$t102 = ((ord($__astroPHP_M[$t101])) !== 255);
if ($t102) { continue 11; }
break 15;
} while (false);
$t103 = $l1 + 4; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l1 = ((unpack('V', $__astroPHP_M, $t103)[1]) + 32) & 0xFFFFFFFF;
continue 10;
} while (false);
do {
$t104 = $l1 + 4; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l7 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = $l7 + 8; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l1 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l1 + 8; if ($t106 < 0 || $t106 + 1 > $__astroPHP_N) __oob($t106);
$t107 = ((ord($__astroPHP_M[$t106])) !== 3);
if ($t107) { break 1; }
$t108 = $l1 + 12; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
C41::f41(unpack('V', $__astroPHP_M, $t108)[1]);
} while (false);
do {
$t109 = $l1 + 16; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l3 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = ($l3 === 0);
if ($t110) { break 1; }
C25::f25($l0, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
C1615::f1615(($l2 + 112) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
do {
$t111 = $l2 + 116; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l3 = unpack('V', $__astroPHP_M, $t111)[1];
$t112 = ($l3 === 0);
if ($t112) { break 1; }
$t113 = $l2 + 112; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l1 = unpack('V', $__astroPHP_M, $t113)[1];
$l6 = ($l1 + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l1 + 8) & 0xFFFFFFFF;
$l4 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l3;
$l4 = $l4;
$t114 = $l4 + 4; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l3 = unpack('V', $__astroPHP_M, $t114)[1];
do {
do {
$t115 = $l4; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$t116 = ((ord($__astroPHP_M[$t115])) !== 1);
if ($t116) { break 1; }
C10::f10($l0, ($l3 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t117 = $l3 + 16; if ($t117 < 0 || $t117 + 1 > $__astroPHP_N) __oob($t117);
$l4 = ord($__astroPHP_M[$t117]);
$t118 = ($l4 === 255);
if ($t118) { break 1; }
do {
do {
do {
$t119 = $l4;
if ($t119 === 0) { break 4; } elseif ($t119 === 1) { break 1; } elseif ($t119 === 2) { break 2; } elseif ($t119 === 3) { break 3; } else { break 4; }
} while (false);
$t120 = $l3 + 20; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$l3 = unpack('V', $__astroPHP_M, $t120)[1];
$t121 = $l3 + 8; if ($t121 < 0 || $t121 + 1 > $__astroPHP_N) __oob($t121);
$t122 = ((ord($__astroPHP_M[$t121])) === 64);
if ($t122) { break 3; }
C10::f10($l0, ($l3 + 8) & 0xFFFFFFFF);
break 3;
} while (false);
$t123 = $l3 + 20; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
C28::f28($l0, unpack('V', $__astroPHP_M, $t123)[1]);
break 2;
} while (false);
$t124 = $l3 + 20; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
C1615::f1615(($l2 + 104) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t124)[1]) + 20) & 0xFFFFFFFF);
$t125 = $l2 + 108; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l3 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = ($l3 === 0);
if ($t126) { break 1; }
$l3 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t127 = $l2 + 104; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l4 = unpack('V', $__astroPHP_M, $t127)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C27::f27($l0, $l4);
$l5 = ($l3 + 4294967288) & 0xFFFFFFFF;
$l3 = $l5;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t128 = $l5;
if ($t128) { continue 1; }
break;
}
} while (false);
$l3 = ($l1 + ((($l1 === $l6)) ? 0 : 8)) & 0xFFFFFFFF;
$l4 = $l1;
$t129 = ($l1 !== $l6);
if ($t129) { continue 1; }
break;
}
} while (false);
C1615::f1615(($l2 + 96) & 0xFFFFFFFF, ($l7 + 12) & 0xFFFFFFFF);
do {
$t130 = $l2 + 100; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l1 = unpack('V', $__astroPHP_M, $t130)[1];
$t131 = ($l1 === 0);
if ($t131) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t132 = $l2 + 96; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$l3 = unpack('V', $__astroPHP_M, $t132)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C27::f27($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t133 = $l4;
if ($t133) { continue 1; }
break;
}
} while (false);
$t134 = $l7 + 28; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l1 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = ($l1 === 0);
if ($t135) { break 13; }
$t136 = $l1 + 8; if ($t136 < 0 || $t136 + 1 > $__astroPHP_N) __oob($t136);
$t137 = ((ord($__astroPHP_M[$t136])) !== 3);
if ($t137) { break 13; }
$t138 = $l1 + 12; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
C41::f41(unpack('V', $__astroPHP_M, $t138)[1]);
break 13;
} while (false);
$t139 = $l1 + 4; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
C1615::f1615(($l2 + 120) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t139)[1]) + 20) & 0xFFFFFFFF);
$t140 = $l2 + 124; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l1 = unpack('V', $__astroPHP_M, $t140)[1];
$t141 = ($l1 === 0);
if ($t141) { break 12; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t142 = $l2 + 120; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l3 = unpack('V', $__astroPHP_M, $t142)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C27::f27($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t143 = $l4;
if ($t143) { continue 1; }
break 13;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t144 = $l1 + 4; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$l1 = unpack('V', $__astroPHP_M, $t144)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
C11::f11($l0, ($l1 + 16) & 0xFFFFFFFF);
break 11;
} while (false);
$t145 = $l1 + 4; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l1 = unpack('V', $__astroPHP_M, $t145)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
C11::f11($l0, ($l1 + 16) & 0xFFFFFFFF);
break 10;
} while (false);
$t146 = $l1 + 4; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l1 = unpack('V', $__astroPHP_M, $t146)[1];
C11::f11($l0, ($l1 + 8) & 0xFFFFFFFF);
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 5;
} while (false);
$t147 = $l1 + 4; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$l1 = ((unpack('V', $__astroPHP_M, $t147)[1]) + 8) & 0xFFFFFFFF;
continue 4;
} while (false);
$t148 = $l1 + 4; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$l1 = unpack('V', $__astroPHP_M, $t148)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
$t149 = $l1 + 16; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
C1615::f1615(($l2 + 128) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t149)[1]) + 8) & 0xFFFFFFFF);
$t150 = $l2 + 132; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$l1 = unpack('V', $__astroPHP_M, $t150)[1];
$t151 = ($l1 === 0);
if ($t151) { break 7; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t152 = $l2 + 128; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$l3 = unpack('V', $__astroPHP_M, $t152)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C11::f11($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t153 = $l4;
if ($t153) { continue 1; }
break 8;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t154 = $l1 + 4; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
C1615::f1615(($l2 + 136) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t154)[1]) + 32) & 0xFFFFFFFF);
$t155 = $l2 + 140; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l1 = unpack('V', $__astroPHP_M, $t155)[1];
$t156 = ($l1 === 0);
if ($t156) { break 6; }
$l3 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t157 = $l2 + 136; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l1 = unpack('V', $__astroPHP_M, $t157)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l3;
$l1 = $l1;
$l3 = $l1;
do {
$t158 = $l1; if ($t158 < 0 || $t158 + 1 > $__astroPHP_N) __oob($t158);
$t159 = ((ord($__astroPHP_M[$t158])) !== 64);
if ($t159) { break 1; }
$t160 = (($l1 + 4) & 0xFFFFFFFF); if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$l3 = ((unpack('V', $__astroPHP_M, $t160)[1]) + 8) & 0xFFFFFFFF;
} while (false);
C10::f10($l0, $l3);
$l4 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l3 = $l4;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$t161 = ($l4 === 0);
if ($t161) { break 7; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t162 = ($l3 <= 47);
if ($t162) { break 4; }
$t163 = $l1 + 4; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l1 = unpack('V', $__astroPHP_M, $t163)[1];
C10::f10($l0, ($l1 + 8) & 0xFFFFFFFF);
$t164 = ($l3 !== 48);
if ($t164) { break 5; }
$l1 = ($l1 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060236);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060204);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 144) & 0xFFFFFFFF;
return;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
