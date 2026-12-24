<?php
namespace AstroPHP\Internal\Generated;
final class C863 {
public static function f863($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 480) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
C858::f858(($l2 + 16) & 0xFFFFFFFF, $l1);
$t0 = $l1 + 312; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 312; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$l4 = 0;
do {
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l1 + 316; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 300; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 304; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
$t9 = $l1 + 328; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l6 < $l5);
if ($t10) { break 1; }
$t11 = $l1 + 328; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = ($l6 === $l5);
if ($t13) { break 1; }
$t14 = $l1 + 324; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = ((unpack('V', $__astroPHP_M, $t14)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = ($l6 - $l5) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$t15 = $l6;
if ($t15) { continue 1; }
break;
}
} while (false);
do {
do {
$t16 = $l1 + 160; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ((unpack('V', $__astroPHP_M, $t16)[1]) === 0);
if ($t17) { break 1; }
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = ord($__astroPHP_M[$t18]);
if ($t19) { break 1; }
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
C1588::f1588(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t20)[1]);
$t21 = $l1 + 540; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 108; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 304; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l2 + 24; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
C208::f208(($l2 + 300) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t27 = $l1 + 328; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l4 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l1 + 320; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ($l4 !== (unpack('V', $__astroPHP_M, $t28)[1]));
if ($t29) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t30 = $l1 + 324; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = (((unpack('V', $__astroPHP_M, $t30)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t32 = $l3; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 328; $t34 = ($l4 + 1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 544; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
C1588::f1588(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t35)[1]);
$t36 = $l1 + 540; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l2 + 108; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 304; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l2 + 24; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
} while (false);
$l4 = 1;
} while (false);
$l7 = $l4;
$l8 = ($l1 + 312) & 0xFFFFFFFF;
$l9 = ($l1 + 320) & 0xFFFFFFFF;
$t42 = $l1 + 252; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l4; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l14 = ((unpack('P', $__astroPHP_M, $t43)[1]) ^ -1) & -9187201950435737472;
$l5 = ($l4 + 8) & 0xFFFFFFFF;
$l4 = $l4;
$t44 = $l1 + 264; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l10 = unpack('V', $__astroPHP_M, $t44)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l4;
$l3 = $l5;
$l14 = $l14;
do {
do {
$l11 = $l10;
$t45 = $l11;
if ($t45) { break 1; }
$l14 = $l14;
$l4 = $l3;
$l5 = $l6;
$l6 = 0;
$l3 = 0;
break 2;
} while (false);
$l4 = $l6;
$l5 = $l3;
$l10 = $l3;
$l6 = $l6;
$l15 = $l14;
do {
$t46 = ($l14 !== 0);
if ($t46) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = ($l4 + 4294967008) & 0xFFFFFFFF;
$l4 = $l3;
$l6 = $l5;
$l10 = ($l6 + 8) & 0xFFFFFFFF;
$l5 = $l10;
$t47 = $l6; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$l14 = (unpack('P', $__astroPHP_M, $t47)[1]) & -9187201950435737472;
$t48 = ($l14 === -9187201950435737472);
if ($t48) { continue 1; }
break;
}
$l10 = $l10;
$l6 = $l3;
$l15 = $l14 ^ -9187201950435737472;
} while (false);
$l15 = $l15;
$l14 = (__add64($l15, -1)) & $l15;
$l4 = $l10;
$l3 = $l6;
$l5 = $l3;
$l6 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l3 = ((($l3 + (__mul32(((0 - ((((__ctz64($l15)) & 0xFFFFFFFF)) >> (3 & 31))) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF) + 4294967264) & 0xFFFFFFFF;
} while (false);
$l6 = $l6;
$l10 = $l5;
$l5 = $l4;
$l14 = $l14;
do {
$l4 = $l3;
$t49 = ($l4 === 0);
if ($t49) { break 1; }
$t50 = $l4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l4 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = C861::f861(unpack('V', $__astroPHP_M, $t50)[1], unpack('V', $__astroPHP_M, $t51)[1]);
$l3 = $t52;
do {
$t53 = $l1 + 328; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l4 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l1 + 320; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l4 !== (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
C201::f201($l9);
} while (false);
$t56 = $l1 + 324; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = (((unpack('V', $__astroPHP_M, $t56)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t58 = $l3; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l1 + 328; $t60 = ($l4 + 1) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$l14 = $l14;
$l5 = $l5;
$l4 = $l10;
$l10 = $l6;
continue 2;
} while (false);
break;
}
$l4 = 0;
do {
$t61 = $l1 + 308; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = (__s32((unpack('V', $__astroPHP_M, $t61)[1])) > __s32(4294967295));
if ($t62) { break 1; }
$t63 = C860::f860();
$l4 = $t63;
} while (false);
$l5 = $l7;
do {
$l4 = $l4;
$t64 = ($l4 === 0);
if ($t64) { break 1; }
C856::f856(($l1 + 152) & 0xFFFFFFFF);
C856::f856($l9);
do {
$t65 = $l1 + 328; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l5 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l1 + 320; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = ($l5 !== (unpack('V', $__astroPHP_M, $t66)[1]));
if ($t67) { break 1; }
C201::f201($l9);
} while (false);
$t68 = $l1 + 324; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = (((unpack('V', $__astroPHP_M, $t68)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t70 = $l4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l1 + 328; $t72 = ($l5 + 1) & 0xFFFFFFFF; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$l5 = 1;
} while (false);
$l5 = $l5;
$t73 = $l2 + 120; $t74 = 0; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l2 + 112; $t76 = 17179869184; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
do {
do {
$t77 = $l1 + 160; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = unpack('V', $__astroPHP_M, $t77)[1];
if ($t78) { break 1; }
$t79 = $l1 + 328; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = unpack('V', $__astroPHP_M, $t79)[1];
if ($t80) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l4 = 0;
$t81 = C855::f855($l1);
$l6 = $t81;
$t82 = ($l6 === 0);
if ($t82) { break 1; }
do {
$t83 = $l2 + 120; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l4 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = $l2 + 112; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = ($l4 !== (unpack('V', $__astroPHP_M, $t84)[1]));
if ($t85) { break 1; }
C201::f201(($l2 + 112) & 0xFFFFFFFF);
} while (false);
$t86 = $l2 + 116; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = (((unpack('V', $__astroPHP_M, $t86)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t88 = $l6; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l2 + 120; $t90 = ($l4 + 1) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$l4 = 1;
} while (false);
$l3 = $l4;
__copy($__astroPHP_M, ($l2 + 300) & 0xFFFFFFFF, ($l1 + 360) & 0xFFFFFFFF, 180);
C447::f447(($l2 + 144) & 0xFFFFFFFF, ($l2 + 300) & 0xFFFFFFFF);
__copy($__astroPHP_M, ($l2 + 300) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF, 136);
$t91 = $l2 + 281; if ($t91 < 0 || $t91 + 2 > $__astroPHP_N) __oob($t91);
$t92 = $l2 + 124; $t93 = (ord($__astroPHP_M[$t91]) | (ord($__astroPHP_M[$t91 + 1]) << 8)); if ($t92 < 0 || $t92 + 2 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255);
$t94 = $l2 + 283; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$t95 = $l2 + 126; $t96 = ord($__astroPHP_M[$t94]); if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255);
$t97 = $l2 + 280; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$l6 = ord($__astroPHP_M[$t97]);
$t98 = $l2 + 292; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l2 + 136; $t100 = unpack('V', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l2 + 284; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = $l2 + 128; $t103 = unpack('P', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
do {
$t104 = $l2 + 120; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l4 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = ($l4 === 1);
if ($t105) { break 1; }
do {
$t106 = $l1 + 328; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = $l1 + 160; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = $l2 + 136; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l10 = ((((unpack('V', $__astroPHP_M, $t106)[1]) + (unpack('V', $__astroPHP_M, $t107)[1])) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t108)[1])) & 0xFFFFFFFF;
$t109 = $l2 + 112; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = ($l10 <= (((unpack('V', $__astroPHP_M, $t109)[1]) - $l4) & 0xFFFFFFFF));
if ($t110) { break 1; }
C1776::f1776(($l2 + 112) & 0xFFFFFFFF, $l4, $l10, 4, 4);
} while (false);
$t111 = $l1 + 156; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l10 = unpack('V', $__astroPHP_M, $t111)[1];
do {
$t112 = $l1 + 160; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$l4 = unpack('V', $__astroPHP_M, $t112)[1];
$t113 = $l2 + 112; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = $l2 + 120; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l7 = unpack('V', $__astroPHP_M, $t114)[1];
$t115 = ($l4 <= (((unpack('V', $__astroPHP_M, $t113)[1]) - $l7) & 0xFFFFFFFF));
if ($t115) { break 1; }
C1776::f1776(($l2 + 112) & 0xFFFFFFFF, $l7, $l4, 4, 4);
} while (false);
do {
$t116 = ($l4 === 0);
if ($t116) { break 1; }
$l7 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t117 = ($l7 === 0);
if ($t117) { break 1; }
$t118 = $l2 + 116; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = $l2 + 120; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t118)[1]) + (((unpack('V', $__astroPHP_M, $t119)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l10, $l7);
} while (false);
$t120 = $l1 + 160; $t121 = 0; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l2 + 120; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l10 = ((unpack('V', $__astroPHP_M, $t122)[1]) + $l4) & 0xFFFFFFFF;
$t123 = $l2 + 120; $t124 = $l10; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = $l1 + 324; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l7 = unpack('V', $__astroPHP_M, $t125)[1];
do {
$t126 = $l1 + 328; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$l4 = unpack('V', $__astroPHP_M, $t126)[1];
$t127 = $l2 + 112; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$t128 = ($l4 <= (((unpack('V', $__astroPHP_M, $t127)[1]) - $l10) & 0xFFFFFFFF));
if ($t128) { break 1; }
C1776::f1776(($l2 + 112) & 0xFFFFFFFF, $l10, $l4, 4, 4);
} while (false);
do {
$t129 = ($l4 === 0);
if ($t129) { break 1; }
$l10 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t130 = ($l10 === 0);
if ($t130) { break 1; }
$t131 = $l2 + 116; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$t132 = $l2 + 120; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t131)[1]) + (((unpack('V', $__astroPHP_M, $t132)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l7, $l10);
} while (false);
$t133 = $l1 + 328; $t134 = 0; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$__astroPHP_M[$t133] = chr($t134 & 255); $__astroPHP_M[$t133 + 1] = chr(($t134 >> 8) & 255); $__astroPHP_M[$t133 + 2] = chr(($t134 >> 16) & 255); $__astroPHP_M[$t133 + 3] = chr(($t134 >> 24) & 255);
$t135 = $l2 + 120; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l10 = ((unpack('V', $__astroPHP_M, $t135)[1]) + $l4) & 0xFFFFFFFF;
$t136 = $l2 + 120; $t137 = $l10; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l2 + 132; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$l7 = unpack('V', $__astroPHP_M, $t138)[1];
do {
$t139 = $l2 + 136; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l4 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = $l2 + 112; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$t141 = ($l4 <= (((unpack('V', $__astroPHP_M, $t140)[1]) - $l10) & 0xFFFFFFFF));
if ($t141) { break 1; }
C1776::f1776(($l2 + 112) & 0xFFFFFFFF, $l10, $l4, 4, 4);
} while (false);
do {
$t142 = ($l4 === 0);
if ($t142) { break 1; }
$l10 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t143 = ($l10 === 0);
if ($t143) { break 1; }
$t144 = $l2 + 116; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$t145 = $l2 + 120; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t144)[1]) + (((unpack('V', $__astroPHP_M, $t145)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l7, $l10);
} while (false);
$t146 = $l2 + 136; $t147 = 0; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l2 + 120; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = $l2 + 120; $t150 = ((unpack('V', $__astroPHP_M, $t148)[1]) + $l4) & 0xFFFFFFFF; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
} while (false);
$t151 = $l1 + 196; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$l4 = unpack('V', $__astroPHP_M, $t151)[1];
$t152 = $l1 + 196; $t153 = 0; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$__astroPHP_M[$t152] = chr($t153 & 255); $__astroPHP_M[$t152 + 1] = chr(($t153 >> 8) & 255); $__astroPHP_M[$t152 + 2] = chr(($t153 >> 16) & 255); $__astroPHP_M[$t152 + 3] = chr(($t153 >> 24) & 255);
$t154 = $l1 + 188; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
$l14 = unpack('P', $__astroPHP_M, $t154)[1];
$t155 = $l1 + 188; $t156 = 17179869184; if ($t155 < 0 || $t155 + 8 > $__astroPHP_N) __oob($t155);
__st64($__astroPHP_M, $t155, $t156);
$t157 = $l2 + 152; $t158 = $l4; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$__astroPHP_M[$t157] = chr($t158 & 255); $__astroPHP_M[$t157 + 1] = chr(($t158 >> 8) & 255); $__astroPHP_M[$t157 + 2] = chr(($t158 >> 16) & 255); $__astroPHP_M[$t157 + 3] = chr(($t158 >> 24) & 255);
$t159 = $l2 + 144; $t160 = $l14; if ($t159 < 0 || $t159 + 8 > $__astroPHP_N) __oob($t159);
__st64($__astroPHP_M, $t159, $t160);
do {
do {
do {
$t161 = ((($l14 & 0xFFFFFFFF)) <= $l4);
if ($t161) { break 1; }
C1779::f1779(($l2 + 8) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF, $l4, 4, 8);
$t162 = $l2 + 8; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$l4 = unpack('V', $__astroPHP_M, $t162)[1];
$t163 = ($l4 !== 4294967295);
if ($t163) { break 2; }
} while (false);
$t164 = $l2 + 152; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$l10 = unpack('V', $__astroPHP_M, $t164)[1];
$t165 = $l2 + 148; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$l7 = unpack('V', $__astroPHP_M, $t165)[1];
$l4 = 1;
$t166 = $l2 + 108; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l11 = unpack('V', $__astroPHP_M, $t166)[1];
$t167 = C1748::f1748($l11);
$t168 = ($t167 === 0);
if ($t168) { break 2; }
$l4 = $l11 & 4294902015;
do {
$t169 = $l6 & 1;
if ($t169) { break 1; }
$t170 = $l2 + 108; $t171 = $l4; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l1 + 336; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l11 = unpack('V', $__astroPHP_M, $t172)[1];
$t173 = $l1 + 332; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$l12 = unpack('V', $__astroPHP_M, $t173)[1];
do {
$t174 = $l1 + 340; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$l4 = unpack('V', $__astroPHP_M, $t174)[1];
$t175 = $l2 + 112; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = $l2 + 120; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$l13 = unpack('V', $__astroPHP_M, $t176)[1];
$t177 = ($l4 <= (((unpack('V', $__astroPHP_M, $t175)[1]) - $l13) & 0xFFFFFFFF));
if ($t177) { break 1; }
C1776::f1776(($l2 + 112) & 0xFFFFFFFF, $l13, $l4, 4, 4);
} while (false);
do {
$t178 = ($l4 === 0);
if ($t178) { break 1; }
$l13 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t179 = ($l13 === 0);
if ($t179) { break 1; }
$t180 = $l2 + 116; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$t181 = $l2 + 120; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t180)[1]) + (((unpack('V', $__astroPHP_M, $t181)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l11, $l13);
} while (false);
$t182 = $l2 + 120; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$t183 = $l2 + 120; $t184 = ((unpack('V', $__astroPHP_M, $t182)[1]) + $l4) & 0xFFFFFFFF; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$t185 = $l2 + 148; $t186 = $l11; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
$t187 = $l2 + 144; $t188 = $l12; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$__astroPHP_M[$t187] = chr($t188 & 255); $__astroPHP_M[$t187 + 1] = chr(($t188 >> 8) & 255); $__astroPHP_M[$t187 + 2] = chr(($t188 >> 16) & 255); $__astroPHP_M[$t187 + 3] = chr(($t188 >> 24) & 255);
C112::f112(($l2 + 144) & 0xFFFFFFFF, 4, 4);
$l4 = 0;
break 3;
} while (false);
$t189 = $l2 + 108; $t190 = $l4 | 256; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255); $__astroPHP_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroPHP_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroPHP_M[$t189 + 3] = chr(($t190 >> 24) & 255);
$t191 = $l1 + 168; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$l11 = unpack('V', $__astroPHP_M, $t191)[1];
do {
$t192 = $l1 + 172; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$l4 = unpack('V', $__astroPHP_M, $t192)[1];
$t193 = $l2 + 112; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$t194 = $l2 + 120; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$l12 = unpack('V', $__astroPHP_M, $t194)[1];
$t195 = ($l4 <= (((unpack('V', $__astroPHP_M, $t193)[1]) - $l12) & 0xFFFFFFFF));
if ($t195) { break 1; }
C1776::f1776(($l2 + 112) & 0xFFFFFFFF, $l12, $l4, 4, 4);
} while (false);
do {
$t196 = ($l4 === 0);
if ($t196) { break 1; }
$l12 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t197 = ($l12 === 0);
if ($t197) { break 1; }
$t198 = $l2 + 116; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$t199 = $l2 + 120; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t198)[1]) + (((unpack('V', $__astroPHP_M, $t199)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l11, $l12);
} while (false);
$t200 = $l1 + 172; $t201 = 0; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l2 + 120; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$t203 = $l2 + 120; $t204 = ((unpack('V', $__astroPHP_M, $t202)[1]) + $l4) & 0xFFFFFFFF; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$l4 = 1;
break 2;
} while (false);
$t205 = $l2 + 12; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
C1851::f1851($l4, unpack('V', $__astroPHP_M, $t205)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = $l4;
$t206 = $l2 + 112; if ($t206 < 0 || $t206 + 8 > $__astroPHP_N) __oob($t206);
$t207 = $l0; $t208 = unpack('P', $__astroPHP_M, $t206)[1]; if ($t207 < 0 || $t207 + 8 > $__astroPHP_N) __oob($t207);
__st64($__astroPHP_M, $t207, $t208);
$t209 = $l2 + 120; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$t210 = $l0 + 8; $t211 = unpack('V', $__astroPHP_M, $t209)[1]; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$__astroPHP_M[$t210] = chr($t211 & 255); $__astroPHP_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroPHP_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroPHP_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = (($l1 + (($l5) ? 544 : 216)) & 0xFFFFFFFF); if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$l4 = unpack('V', $__astroPHP_M, $t212)[1];
__copy($__astroPHP_M, ($l0 + 152) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF, 96);
__copy($__astroPHP_M, ($l0 + 12) & 0xFFFFFFFF, ($l2 + 300) & 0xFFFFFFFF, 136);
$t213 = $l0 + 148; $t214 = $l6; if ($t213 < 0 || $t213 + 1 > $__astroPHP_N) __oob($t213);
$__astroPHP_M[$t213] = chr($t214 & 255);
$t215 = $l0 + 273; $t216 = $l3; if ($t215 < 0 || $t215 + 1 > $__astroPHP_N) __oob($t215);
$__astroPHP_M[$t215] = chr($t216 & 255);
$t217 = $l0 + 272; $t218 = $l5; if ($t217 < 0 || $t217 + 1 > $__astroPHP_N) __oob($t217);
$__astroPHP_M[$t217] = chr($t218 & 255);
$t219 = $l0 + 268; $t220 = $l4; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$__astroPHP_M[$t219] = chr($t220 & 255); $__astroPHP_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroPHP_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroPHP_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = $l0 + 264; $t222 = 0; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$__astroPHP_M[$t221] = chr($t222 & 255); $__astroPHP_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroPHP_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroPHP_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = $l0 + 256; $t224 = 16; if ($t223 < 0 || $t223 + 8 > $__astroPHP_N) __oob($t223);
__st64($__astroPHP_M, $t223, $t224);
$t225 = $l0 + 252; $t226 = $l10; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$t227 = $l0 + 248; $t228 = $l7; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = $l2 + 124; if ($t229 < 0 || $t229 + 2 > $__astroPHP_N) __oob($t229);
$t230 = $l0 + 149; $t231 = (ord($__astroPHP_M[$t229]) | (ord($__astroPHP_M[$t229 + 1]) << 8)); if ($t230 < 0 || $t230 + 2 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255); $__astroPHP_M[$t230 + 1] = chr(($t231 >> 8) & 255);
$t232 = $l2 + 126; if ($t232 < 0 || $t232 + 1 > $__astroPHP_N) __oob($t232);
$t233 = $l0 + 151; $t234 = ord($__astroPHP_M[$t232]); if ($t233 < 0 || $t233 + 1 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255);
do {
$t235 = $l2 + 136; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$l5 = unpack('V', $__astroPHP_M, $t235)[1];
$t236 = ($l5 === 0);
if ($t236) { break 1; }
$t237 = $l2 + 132; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$l4 = unpack('V', $__astroPHP_M, $t237)[1];
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$t238 = $l6;
if ($t238) { continue 1; }
break;
}
} while (false);
$l0 = ($l1 + 152) & 0xFFFFFFFF;
C112::f112(($l2 + 128) & 0xFFFFFFFF, 4, 4);
do {
$t239 = $l1 + 160; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$l5 = unpack('V', $__astroPHP_M, $t239)[1];
$t240 = ($l5 === 0);
if ($t240) { break 1; }
$t241 = $l1 + 156; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$l4 = unpack('V', $__astroPHP_M, $t241)[1];
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$t242 = $l6;
if ($t242) { continue 1; }
break;
}
} while (false);
$l3 = ($l1 + 188) & 0xFFFFFFFF;
C112::f112($l0, 4, 4);
$l0 = ($l1 + 164) & 0xFFFFFFFF;
do {
$t243 = $l1 + 172; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$l5 = unpack('V', $__astroPHP_M, $t243)[1];
$t244 = ($l5 === 0);
if ($t244) { break 1; }
$t245 = $l1 + 168; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$l4 = unpack('V', $__astroPHP_M, $t245)[1];
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$t246 = $l6;
if ($t246) { continue 1; }
break;
}
} while (false);
C112::f112($l0, 4, 4);
C112::f112(($l1 + 176) & 0xFFFFFFFF, 4, 16);
C1728::f1728($l3);
do {
$t247 = $l1 + 4; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$l4 = unpack('V', $__astroPHP_M, $t247)[1];
$t248 = ($l4 === 0);
if ($t248) { break 1; }
$l5 = (__mul32($l4, 12)) & 4294967288;
$l4 = ((($l5 + $l4) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$t249 = ($l4 === 0);
if ($t249) { break 1; }
$t250 = $l1; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
C84::f84(((((unpack('V', $__astroPHP_M, $t250)[1]) - $l5) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF, $l4, 8);
} while (false);
do {
$t251 = $l1 + 20; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$l4 = unpack('V', $__astroPHP_M, $t251)[1];
$t252 = ($l4 === 0);
if ($t252) { break 1; }
$l5 = (__mul32($l4, 12)) & 4294967288;
$l4 = ((($l5 + $l4) & 0xFFFFFFFF) + 25) & 0xFFFFFFFF;
$t253 = ($l4 === 0);
if ($t253) { break 1; }
$t254 = $l1 + 16; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
C84::f84(((((unpack('V', $__astroPHP_M, $t254)[1]) - $l5) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF, $l4, 8);
} while (false);
do {
$t255 = $l1 + 136; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$l4 = unpack('V', $__astroPHP_M, $t255)[1];
$t256 = ($l4 === 2);
if ($t256) { break 1; }
$t257 = ($l4 === 0);
if ($t257) { break 1; }
$t258 = $l1 + 144; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$l4 = unpack('V', $__astroPHP_M, $t258)[1];
$t259 = ($l4 === 0);
if ($t259) { break 1; }
$t260 = $l1 + 140; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
C84::f84(unpack('V', $__astroPHP_M, $t260)[1], $l4, 1);
} while (false);
do {
$t261 = $l1 + 328; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$l5 = unpack('V', $__astroPHP_M, $t261)[1];
$t262 = ($l5 === 0);
if ($t262) { break 1; }
$t263 = $l1 + 324; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$l4 = unpack('V', $__astroPHP_M, $t263)[1];
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$t264 = $l6;
if ($t264) { continue 1; }
break;
}
} while (false);
C112::f112($l9, 4, 4);
do {
$t265 = ($l11 === 0);
if ($t265) { break 1; }
$l0 = ($l1 + 332) & 0xFFFFFFFF;
do {
$t266 = $l1 + 340; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$l5 = unpack('V', $__astroPHP_M, $t266)[1];
$t267 = ($l5 === 0);
if ($t267) { break 1; }
$t268 = $l1 + 336; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$l4 = unpack('V', $__astroPHP_M, $t268)[1];
$l5 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C208::f208($l4);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l6 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l5 = $l6;
$t269 = $l6;
if ($t269) { continue 1; }
break;
}
} while (false);
C112::f112($l0, 4, 4);
} while (false);
do {
$t270 = $l8; if ($t270 < 0 || $t270 + 4 > $__astroPHP_N) __oob($t270);
$t271 = ((unpack('V', $__astroPHP_M, $t270)[1]) === 0);
if ($t271) { break 1; }
C208::f208($l8);
} while (false);
C308::f308(($l1 + 224) & 0xFFFFFFFF);
$l1 = ($l1 + 344) & 0xFFFFFFFF;
C132::f132($l1);
C1728::f1728($l1);
$__astroPHP_G0 = ($l2 + 480) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
