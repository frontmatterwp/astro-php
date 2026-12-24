<?php
namespace AstroPHP\Internal\Generated;
final class C1646 {
public static function f1646($l0, $l1) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = 0 + 1116712; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l2 + 24; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$t3 = 0 + 1116704; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 16; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$l3 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = $l3;
$l5 = 0;
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l6;
$l8 = $l5;
do {
$t6 = $l1 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = (int)(($l6 >= (unpack('V', $__astroPHP_M, $t7)[1])));
$t8 = $l9;
if ($t8) { break 1; }
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (((unpack('V', $__astroPHP_M, $t9)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
} while (false);
$l5 = $l5;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t11 = $l9;
if ($t11) { break 1; }
$t12 = $l1 + 20; $t13 = ($l6 + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 24; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l9 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (((unpack('V', $__astroPHP_M, $t15)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l6 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l1 + 24; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2 + 28; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ((unpack('V', $__astroPHP_M, $t19)[1]) === 0);
if ($t20) { break 2; }
$t21 = C1796::f1796($l4);
$l10 = __mul32((($t21 + $l5) & 0xFFFFFFFF), 2480367069);
$l11 = (__rotl32($l10, 15)) ^ $l10;
$l15 = __mul64((($l11 >> (25 & 31))), 72340172838076673);
$t22 = $l2 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l10 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l2 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l12 = unpack('V', $__astroPHP_M, $t23)[1];
$l13 = 0;
$l11 = $l11;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l13 = $l13;
do {
$l11 = $l11 & $l12;
$t24 = (($l10 + $l11) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l16 = unpack('P', $__astroPHP_M, $t24)[1];
$l17 = $l16 ^ $l15;
$l17 = (($l17 ^ -1) & (__add64($l17, -72340172838076673))) & -9187201950435737472;
$t25 = ($l17 === 0);
if ($t25) { break 1; }
$l17 = $l17;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l17 = $l17;
$t26 = (((($l10 - (((((((((__ctz64($l17)) & 0xFFFFFFFF)) >> (3 & 31)) + $l11) & 0xFFFFFFFF) & $l12) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l5 === (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 6; }
$l18 = (__add64($l17, -1)) & $l17;
$l17 = $l18;
$t28 = (((int)(($l18 === 0))) === 0);
if ($t28) { continue 1; }
break;
}
} while (false);
$t29 = (((int)(((($l16 & ($l16 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t29) { break 3; }
$l14 = ($l13 + 8) & 0xFFFFFFFF;
$l13 = $l14;
$l11 = ($l11 + $l14) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = $l0 + 2; $t31 = $l8; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l0 + 1; $t33 = $l7; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l0; $t35 = 0; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = $l2 + 20; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l5 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = ($l5 === 0);
if ($t37) { break 10; }
$l6 = (((($l5 << (2 & 31)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF) & 4294967288;
$l9 = $l6;
$l5 = ((($l5 + $l6) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF;
$l6 = $l5;
$t38 = ($l5 === 0);
if ($t38) { break 10; }
break 8;
} while (false);
do {
$l10 = ((((((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l5) + 4294967196) & 0xFFFFFFFF;
$t39 = ($l10 > 21);
if ($t39) { break 1; }
$t40 = ((((1 << ($l10 & 31)) & 0xFFFFFFFF) & 2523689) === 0);
if ($t40) { break 1; }
$l7 = $l7;
$t41 = ($l5 !== 117);
if ($t41) { break 4; }
$t42 = $l2 + 28; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = ((unpack('V', $__astroPHP_M, $t42)[1]) === 0);
if ($t43) { break 3; }
$t44 = C1796::f1796($l4);
$l7 = ((__mul32($t44, 2480367069)) + 625538014) & 0xFFFFFFFF;
$l13 = (__rotl32($l7, 15)) ^ $l7;
$l15 = __mul64((($l13 >> (25 & 31))), 72340172838076673);
$t45 = $l2 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l7 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l2 + 20; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l10 = unpack('V', $__astroPHP_M, $t46)[1];
$l12 = 0;
$l13 = $l13;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l12;
do {
do {
do {
$l13 = $l13 & $l10;
$t47 = (($l7 + $l13) & 0xFFFFFFFF); if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l16 = unpack('P', $__astroPHP_M, $t47)[1];
$l17 = $l16 ^ $l15;
$l17 = (($l17 ^ -1) & (__add64($l17, -72340172838076673))) & -9187201950435737472;
$t48 = ($l17 === 0);
if ($t48) { break 1; }
$l17 = $l17;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l17 = $l17;
$t49 = (((($l7 - (((((((((__ctz64($l17)) & 0xFFFFFFFF)) >> (3 & 31)) + $l13) & 0xFFFFFFFF) & $l10) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ((unpack('V', $__astroPHP_M, $t49)[1]) === 118);
if ($t50) { break 3; }
$l18 = (__add64($l17, -1)) & $l17;
$l17 = $l18;
$t51 = (((int)(($l18 === 0))) === 0);
if ($t51) { continue 1; }
break;
}
} while (false);
$t52 = ((($l16 & ($l16 << (1 & 63))) & -9187201950435737472) === 0);
if ($t52) { break 2; }
break 6;
} while (false);
$t53 = $l1 + 28; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l5 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = C1648::f1648(($l5 + $l9) & 0xFFFFFFFF, ($l5 + $l6) & 0xFFFFFFFF);
$l5 = $t54;
break 7;
} while (false);
$l11 = ($l12 + 8) & 0xFFFFFFFF;
$l12 = $l11;
$l13 = ($l13 + $l11) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = $l1 + 28; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l5 = unpack('V', $__astroPHP_M, $t55)[1];
C1649::f1649($l2, $l1, $l9, $l6);
$t56 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l2 + 4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = C1650::f1650(($l5 + $l9) & 0xFFFFFFFF, ($l5 + $l6) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t56)[1], unpack('V', $__astroPHP_M, $t57)[1]);
$l5 = $t58;
break 4;
} while (false);
$t59 = $l1 + 28; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l5 = unpack('V', $__astroPHP_M, $t59)[1];
C1649::f1649(($l2 + 8) & 0xFFFFFFFF, $l1, $l9, $l6);
$t60 = $l2 + 8; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l2 + 12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = C1651::f1651(($l5 + $l9) & 0xFFFFFFFF, ($l5 + $l6) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t60)[1], unpack('V', $__astroPHP_M, $t61)[1]);
$l5 = $t62;
break 3;
} while (false);
$l7 = 1;
} while (false);
$l10 = $l8;
$l7 = $l7;
$t63 = ($l5 !== 118);
if ($t63) { break 3; }
$t64 = $l2 + 28; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ((unpack('V', $__astroPHP_M, $t64)[1]) === 0);
if ($t65) { break 2; }
$t66 = C1796::f1796($l3);
$l7 = ((__mul32($t66, 2480367069)) + 2440138241) & 0xFFFFFFFF;
$l8 = (__rotl32($l7, 15)) ^ $l7;
$l15 = __mul64((($l8 >> (25 & 31))), 72340172838076673);
$t67 = $l2 + 16; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l7 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l2 + 20; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l10 = unpack('V', $__astroPHP_M, $t68)[1];
$l12 = 0;
$l8 = $l8;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l12;
do {
$l8 = $l8 & $l10;
$t69 = (($l7 + $l8) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$l16 = unpack('P', $__astroPHP_M, $t69)[1];
$l17 = $l16 ^ $l15;
$l17 = (($l17 ^ -1) & (__add64($l17, -72340172838076673))) & -9187201950435737472;
$t70 = ($l17 === 0);
if ($t70) { break 1; }
$l17 = $l17;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l17 = $l17;
$t71 = (((($l7 - (((((((((__ctz64($l17)) & 0xFFFFFFFF)) >> (3 & 31)) + $l8) & 0xFFFFFFFF) & $l10) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = ((unpack('V', $__astroPHP_M, $t71)[1]) === 117);
if ($t72) { break 4; }
$l18 = (__add64($l17, -1)) & $l17;
$l17 = $l18;
$t73 = (((int)(($l18 === 0))) === 0);
if ($t73) { continue 1; }
break;
}
} while (false);
$t74 = (((int)(((($l16 & ($l16 << (1 & 63))) & -9187201950435737472) === 0))) === 0);
if ($t74) { break 4; }
$l13 = ($l12 + 8) & 0xFFFFFFFF;
$l12 = $l13;
$l8 = ($l8 + $l13) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t75 = $l1 + 28; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l5 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = C1648::f1648(($l5 + $l9) & 0xFFFFFFFF, ($l5 + $l6) & 0xFFFFFFFF);
$l5 = $t76;
} while (false);
$t77 = $l0; $t78 = 1; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255);
$t79 = $l0 + 4; $t80 = $l5; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l2 + 20; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
$t82 = ($l5 === 0);
if ($t82) { break 5; }
$l6 = (((($l5 << (2 & 31)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF) & 4294967288;
$l9 = $l6;
$l5 = ((($l5 + $l6) & 0xFFFFFFFF) + 9) & 0xFFFFFFFF;
$l6 = $l5;
$t83 = $l5;
if ($t83) { break 3; }
break 5;
} while (false);
$l10 = 1;
$l7 = 1;
} while (false);
$t84 = C1652::f1652(($l2 + 16) & 0xFFFFFFFF, $l5);
$l5 = $l10;
$l6 = $l7;
continue 2;
} while (false);
break;
}
$t85 = $l2 + 16; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
C84::f84(((unpack('V', $__astroPHP_M, $t85)[1]) - $l9) & 0xFFFFFFFF, $l6, 8);
} while (false);
C112::f112($l1, 4, 16);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
