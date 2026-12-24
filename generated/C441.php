<?php
namespace AstroPHP\Internal\Generated;
final class C441 {
public static function f441($l0, $l1, $l2, $l3) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 12; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l5 = ($l0 + 40) & 0xFFFFFFFF;
$t4 = C271::f271(($l0 + 60) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF);
$l14 = $t4;
$l15 = __shru64($l14, 25);
$l16 = __mul64($l15, 72340172838076673);
$t5 = $l0 + 40; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l0 + 44; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$l8 = ($l14 & 0xFFFFFFFF);
$l9 = $l7 & $l8;
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l10;
do {
do {
do {
$l10 = $l9;
$t7 = (($l6 + $l10) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l17 = unpack('P', $__astroPHP_M, $t7)[1];
$l14 = $l17 ^ $l16;
$l14 = (($l14 ^ -1) & (__add64($l14, -72340172838076673))) & -9187201950435737472;
$t8 = ($l14 === 0);
if ($t8) { break 1; }
$l18 = (__add64($l14, -128)) & $l14;
$l19 = $l14;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l14 = $l18;
do {
$l9 = ($l6 + (__mul32(((0 - (((((((__ctz64($l19)) & 0xFFFFFFFF)) >> (3 & 31)) + $l10) & 0xFFFFFFFF) & $l7)) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
$t9 = (($l9 + 4294967276) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l2 !== (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
$l12 = $l9;
$l13 = 0;
$t11 = (($l9 + 4294967272) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = C1937::f1937($l1, unpack('V', $__astroPHP_M, $t11)[1], $l2);
$t13 = ($t12 === 0);
if ($t13) { break 4; }
} while (false);
$l18 = (__add64($l14, -1)) & $l14;
$l19 = $l14;
$t14 = ($l14 !== 0);
if ($t14) { continue 1; }
break;
}
} while (false);
$t15 = ((($l17 & ($l17 << (1 & 63))) & -9187201950435737472) === 0);
if ($t15) { break 2; }
$l12 = $l5;
$l13 = $l1;
} while (false);
$l6 = $l12;
do {
do {
$l7 = $l13;
$t16 = $l7;
if ($t16) { break 1; }
$l0 = $l6;
break 2;
} while (false);
do {
do {
$t17 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l1 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l6 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l9 = unpack('V', $__astroPHP_M, $t18)[1];
$l10 = $l9 & $l8;
$t19 = (($l1 + $l10) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l14 = (unpack('P', $__astroPHP_M, $t19)[1]) & -9187201950435737472;
$t20 = ($l14 === 0);
if ($t20) { break 1; }
$l10 = $l10;
$l14 = $l14;
break 2;
} while (false);
$l12 = 8;
$l13 = $l10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l12;
$l12 = ($l10 + 8) & 0xFFFFFFFF;
$l5 = (($l10 + $l13) & 0xFFFFFFFF) & $l9;
$l13 = $l5;
$l10 = $l5;
$t21 = (($l1 + $l5) & 0xFFFFFFFF); if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l18 = (unpack('P', $__astroPHP_M, $t21)[1]) & -9187201950435737472;
$l14 = $l18;
$t22 = ($l18 === 0);
if ($t22) { continue 1; }
break;
}
} while (false);
$l12 = ((((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l10) & 0xFFFFFFFF) & $l9;
$l10 = $l12;
do {
$t23 = (($l1 + $l12) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (__s32((__s8_32(ord($__astroPHP_M[$t23])))) < __s32(0));
if ($t24) { break 1; }
$t25 = $l1; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l10 = (((__ctz64(((unpack('P', $__astroPHP_M, $t25)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$t26 = $l0 + 32; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l12 = unpack('V', $__astroPHP_M, $t26)[1];
$l10 = $l10;
$l0 = ($l1 + $l10) & 0xFFFFFFFF;
do {
do {
do {
$t27 = $l6 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l13 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l13;
if ($t28) { break 1; }
$t29 = $l0; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = (ord($__astroPHP_M[$t29])) & 1;
if ($t30) { break 2; }
} while (false);
$t31 = $l0; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l8 = ord($__astroPHP_M[$t31]);
$l5 = ($l15 & 0xFFFFFFFF);
$t32 = $l0; $t33 = $l5; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l6 + 8; $t35 = ($l13 - ($l8 & 1)) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$l0 = ($l1 + ((($l10 + 4294967288) & 0xFFFFFFFF) & $l9)) & 0xFFFFFFFF;
$l9 = $l5;
$l10 = $l10;
$l1 = $l1;
break 2;
} while (false);
C276::f276($l4, $l6, 1, ($l6 + 20) & 0xFFFFFFFF, 1);
do {
do {
$t36 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l6 + 4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l0 = unpack('V', $__astroPHP_M, $t37)[1];
$l9 = $l0 & $l8;
$t38 = (($l1 + $l9) & 0xFFFFFFFF); if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l14 = (unpack('P', $__astroPHP_M, $t38)[1]) & -9187201950435737472;
$t39 = ($l14 === 0);
if ($t39) { break 1; }
$l9 = $l9;
$l14 = $l14;
break 2;
} while (false);
$l10 = 8;
$l13 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l10;
$l10 = ($l9 + 8) & 0xFFFFFFFF;
$l8 = (($l9 + $l13) & 0xFFFFFFFF) & $l0;
$l13 = $l8;
$l9 = $l8;
$t40 = (($l1 + $l8) & 0xFFFFFFFF); if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$l18 = (unpack('P', $__astroPHP_M, $t40)[1]) & -9187201950435737472;
$l14 = $l18;
$t41 = ($l18 === 0);
if ($t41) { continue 1; }
break;
}
} while (false);
$l10 = ((((((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31)) + $l9) & 0xFFFFFFFF) & $l0;
$l9 = $l10;
do {
$t42 = (($l1 + $l10) & 0xFFFFFFFF); if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$t43 = (__s32((__s8_32(ord($__astroPHP_M[$t42])))) < __s32(0));
if ($t43) { break 1; }
$t44 = $l1; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$l9 = (((__ctz64(((unpack('P', $__astroPHP_M, $t44)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
$l10 = $l9;
$l9 = ($l1 + $l10) & 0xFFFFFFFF;
$t45 = $l9; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$l13 = ord($__astroPHP_M[$t45]);
$l8 = ($l15 & 0xFFFFFFFF);
$t46 = $l9; $t47 = $l8; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = $l6 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l6 + 8; $t50 = ((unpack('V', $__astroPHP_M, $t48)[1]) - ($l13 & 1)) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l0 = ($l1 + ((($l10 + 4294967288) & 0xFFFFFFFF) & $l0)) & 0xFFFFFFFF;
$l9 = $l8;
$l10 = $l10;
$l1 = $l1;
} while (false);
$t51 = (($l0 + 8) & 0xFFFFFFFF); $t52 = $l9; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l6 + 12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l6 + 12; $t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) + 1) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l0 = ($l1 + (__mul32(((0 - $l10) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
$t56 = (($l0 + 4294967292) & 0xFFFFFFFF); $t57 = $l12; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = (($l0 + 4294967288) & 0xFFFFFFFF); $t59 = 0; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = (($l0 + 4294967280) & 0xFFFFFFFF); $t61 = 4; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = (($l0 + 4294967276) & 0xFFFFFFFF); $t63 = $l2; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = (($l0 + 4294967272) & 0xFFFFFFFF); $t65 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l0 = $l0;
} while (false);
$l0 = $l0;
$l2 = ($l0 + 4294967280) & 0xFFFFFFFF;
do {
$l6 = ($l0 + 4294967284) & 0xFFFFFFFF;
$t66 = $l6; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = (($l0 + 4294967288) & 0xFFFFFFFF); if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l0 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = ((unpack('V', $__astroPHP_M, $t66)[1]) !== $l0);
if ($t68) { break 1; }
$t69 = C389::f389($l2, $l0, 1);
$l0 = $t69 & 255;
$t70 = ($l0 !== 2);
if ($t70) { break 4; }
} while (false);
$t71 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l0 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l6; $t73 = ($l0 + 1) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l0 = ((unpack('V', $__astroPHP_M, $t74)[1]) + (__mul32($l0, 20))) & 0xFFFFFFFF;
$t75 = $l3; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
$t76 = $l0; $t77 = unpack('P', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l3 + 8; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l0 + 8; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
$t81 = $l3 + 16; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l0 + 16; $t83 = unpack('V', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l12 = ($l11 + 8) & 0xFFFFFFFF;
$l9 = (($l12 + $l10) & 0xFFFFFFFF) & $l7;
$l10 = $l12;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l0 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
