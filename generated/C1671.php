<?php
namespace AstroPHP\Internal\Generated;
final class C1671 {
public static function f1671($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
$t0 = $l1 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 >= $l4);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = (($l5 + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 40);
if ($t5) { break 1; }
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t6 = ($l6 >= $l4);
if ($t6) { break 1; }
$l5 = ($l5 + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t7 = $l5 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ((unpack('V', $__astroPHP_M, $t7)[1]) !== 63);
if ($t8) { break 1; }
$t9 = $l1 + 24; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l5 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 24; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l6 = ($l3 + 2) & 0xFFFFFFFF;
$t13 = $l1 + 20; $t14 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
do {
do {
$t15 = ($l6 >= $l4);
if ($t15) { break 1; }
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (((unpack('V', $__astroPHP_M, $t16)[1]) + (($l6 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 8; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) !== 58);
if ($t18) { break 1; }
$l5 = 0;
break 2;
} while (false);
$t19 = $l1 + 24; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
$l5 = ($l3 + 4) & 0xFFFFFFFF;
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = ((((($l3 << (4 & 31)) & 0xFFFFFFFF) + (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF) + 52) & 0xFFFFFFFF;
$l9 = $l6;
$l6 = 0;
$l10 = 0;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l10;
$l6 = $l6;
$l12 = $l9;
$l3 = $l3;
do {
$l9 = $l5;
$l5 = (int)(((($l9 + 4294967294) & 0xFFFFFFFF) >= $l4));
$t21 = $l5;
if ($t21) { break 1; }
$t22 = (($l3 + 4294967284) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l10 = unpack('V', $__astroPHP_M, $t22)[1];
} while (false);
$l10 = $l10;
do {
do {
do {
do {
do {
$t23 = $l5;
if ($t23) { break 1; }
$t24 = ((int)(($l10 !== 58))) & ((int)(($l10 !== 45)));
if ($t24) { break 1; }
$t25 = (($l3 + 4294967284) & 0xFFFFFFFF); if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ((unpack('V', $__astroPHP_M, $t25)[1]) === 45);
if ($t26) { break 2; }
$l3 = 0;
$l5 = $l11;
break 8;
} while (false);
$t27 = $l5;
if ($t27) { break 2; }
$t28 = (($l3 + 4294967284) & 0xFFFFFFFF); if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ((unpack('V', $__astroPHP_M, $t28)[1]) !== 105);
if ($t29) { break 2; }
$t30 = $l1 + 20; $t31 = ($l9 + 4294967295) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = (($l3 + 4294967280) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l1 + 24; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l10 = $l6;
$l13 = 1;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l5 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t35 = $l1 + 20; $t36 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = (($l3 + 4294967280) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 24; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l9 = $l9;
$l3 = $l3;
$l10 = $l5;
$l5 = 0;
$l11 = $l11;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = $l11;
$l5 = $l5;
$l10 = $l10;
$l3 = $l3;
do {
do {
$l9 = $l9;
$l12 = (int)(((($l9 + 4294967295) & 0xFFFFFFFF) >= $l4));
$t40 = $l12;
if ($t40) { break 1; }
do {
$t41 = (($l3 + 4) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l13 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = ($l13 !== 58);
if ($t42) { break 1; }
$l3 = $l5;
$l5 = $l11;
break 10;
} while (false);
$t43 = ($l13 !== 105);
if ($t43) { break 1; }
$t44 = $l1 + 20; $t45 = $l9; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l3; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l1 + 24; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l12 = $l5;
$l13 = 1;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$t49 = $l12;
if ($t49) { break 5; }
do {
$l12 = ($l3 + 4) & 0xFFFFFFFF;
$t50 = $l12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ((unpack('V', $__astroPHP_M, $t50)[1]) !== 109);
if ($t51) { break 1; }
$t52 = $l1 + 20; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l3; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 24; $t56 = unpack('V', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$l12 = ($l5 & 2) >> (1 & 31);
$l13 = 2;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$t57 = $l12; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ((unpack('V', $__astroPHP_M, $t57)[1]) !== 115);
if ($t58) { break 5; }
$t59 = $l1 + 20; $t60 = $l9; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l1 + 24; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$l12 = ($l5 & 4) >> (2 & 31);
$l13 = 4;
$l10 = ($l10 + 1) & 0xFFFFFFFF;
} while (false);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$l10 = $l10;
$l5 = $l5 | $l13;
$l11 = $l12 | $l11;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t64 = $l5;
if ($t64) { break 4; }
do {
$l5 = ($l3 + 4294967284) & 0xFFFFFFFF;
$t65 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ((unpack('V', $__astroPHP_M, $t65)[1]) !== 109);
if ($t66) { break 1; }
$t67 = $l1 + 20; $t68 = ($l9 + 4294967295) & 0xFFFFFFFF; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = (($l3 + 4294967280) & 0xFFFFFFFF); if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l1 + 24; $t71 = unpack('V', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$l10 = ($l6 & 2) >> (1 & 31);
$l13 = 2;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$t72 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ((unpack('V', $__astroPHP_M, $t72)[1]) !== 115);
if ($t73) { break 4; }
$t74 = $l1 + 20; $t75 = ($l9 + 4294967295) & 0xFFFFFFFF; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = (($l3 + 4294967280) & 0xFFFFFFFF); if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = $l1 + 24; $t78 = unpack('V', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$l10 = ($l6 & 4) >> (2 & 31);
$l13 = 4;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
} while (false);
$l5 = ($l9 + 1) & 0xFFFFFFFF;
$l3 = ($l3 + 16) & 0xFFFFFFFF;
$l9 = $l12;
$l6 = $l6 | $l13;
$l10 = $l10 | $l11;
continue 2;
} while (false);
break;
}
$t79 = $l1 + 56; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l3 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l1 + 24; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = C1684::f1684(($l3 + $l8) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t80)[1])) & 0xFFFFFFFF);
$l3 = $t81;
$l5 = 1;
break 3;
} while (false);
$t82 = $l1 + 56; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l3 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = $l1 + 24; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = C1684::f1684(($l3 + $l8) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t83)[1])) & 0xFFFFFFFF);
$l3 = $t84;
$l5 = 1;
break 2;
} while (false);
$l3 = $l3;
do {
$t85 = $l5 & 1;
if ($t85) { break 1; }
do {
do {
$t86 = ((($l6 | $l3) & 255) === 0);
if ($t86) { break 1; }
do {
$t87 = (($l6 & 1) === 0);
if ($t87) { break 1; }
$t88 = $l3 & 1;
if ($t88) { break 3; }
} while (false);
do {
$t89 = (($l6 & 2) === 0);
if ($t89) { break 1; }
$t90 = $l3 & 2;
if ($t90) { break 3; }
} while (false);
do {
$t91 = (($l6 & 4) === 0);
if ($t91) { break 1; }
$t92 = $l3 & 4;
if ($t92) { break 3; }
} while (false);
$t93 = $l1 + 56; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l5 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l1 + 24; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l14 = ((($l6 & 255) << (32 & 63)) | ((($l5 + (unpack('V', $__astroPHP_M, $t94)[1])) & 0xFFFFFFFF))) | (($l3 & 255) << (40 & 63));
$l3 = ($l5 + $l8) & 0xFFFFFFFF;
$l5 = 0;
break 4;
} while (false);
$t95 = $l1 + 56; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l3 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = $l1 + 24; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = C1685::f1685(($l3 + $l8) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t96)[1])) & 0xFFFFFFFF);
$l3 = $t97;
$l5 = 1;
break 3;
} while (false);
$t98 = $l1 + 56; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l3 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = $l1 + 24; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = C1686::f1686(($l3 + $l8) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t99)[1])) & 0xFFFFFFFF);
$l3 = $t100;
$l5 = 1;
break 2;
} while (false);
$t101 = $l1 + 56; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l3 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = $l1 + 24; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = C1687::f1687(($l3 + $l8) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t102)[1])) & 0xFFFFFFFF);
$l3 = $t103;
$l5 = 1;
} while (false);
$l3 = $l3;
$l14 = $l14;
$t104 = $l5;
if ($t104) { break 4; }
$l14 = $l14;
$l3 = $l3;
$l5 = 1;
} while (false);
$l5 = $l5;
$l6 = $l3;
$l14 = $l14;
$t105 = $l1 + 20; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l3 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l1 + 8; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = ($l3 >= (unpack('V', $__astroPHP_M, $t106)[1]));
if ($t107) { break 1; }
$t108 = $l1 + 4; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l9 = ((unpack('V', $__astroPHP_M, $t108)[1]) + (($l3 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t109 = $l9 + 8; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = ((unpack('V', $__astroPHP_M, $t109)[1]) !== 58);
if ($t110) { break 1; }
$t111 = $l9 + 4; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$t112 = $l1 + 24; $t113 = unpack('V', $__astroPHP_M, $t111)[1]; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l1 + 20; $t115 = ($l3 + 1) & 0xFFFFFFFF; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
C1655::f1655(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
$t116 = $l2 + 32; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$l9 = unpack('V', $__astroPHP_M, $t116)[1];
$t117 = $l9;
if ($t117) { break 1; }
$l9 = 0;
break 2;
} while (false);
$t118 = $l2 + 36; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$t119 = $l2 + 8; $t120 = unpack('P', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = $l2 + 44; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = $l2 + 16; $t123 = unpack('V', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l2 + 28; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l3 = unpack('V', $__astroPHP_M, $t124)[1];
$l9 = $l9;
} while (false);
$l4 = $l3;
$t125 = $l2 + 24; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l3 = unpack('V', $__astroPHP_M, $t125)[1];
$l10 = $l9;
$t126 = $l10;
if ($t126) { break 2; }
$t127 = $l0 + 8; $t128 = 4294967295; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l0; $t130 = $l3; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
break 4;
} while (false);
$t131 = $l0 + 8; $t132 = 2; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
break 3;
} while (false);
$t133 = $l2 + 16; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$t134 = $l2 + 56; $t135 = unpack('V', $__astroPHP_M, $t133)[1]; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l2 + 8; if ($t136 < 0 || $t136 + 8 > $__astroPHP_N) __oob($t136);
$t137 = $l2 + 48; $t138 = unpack('P', $__astroPHP_M, $t136)[1]; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
do {
$t139 = $l1 + 20; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l9 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = $l1 + 8; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$t141 = ($l9 >= (unpack('V', $__astroPHP_M, $t140)[1]));
if ($t141) { break 1; }
$t142 = $l1 + 4; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l11 = ((unpack('V', $__astroPHP_M, $t142)[1]) + (($l9 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t143 = $l11 + 8; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$t144 = ((unpack('V', $__astroPHP_M, $t143)[1]) !== 41);
if ($t144) { break 1; }
$t145 = $l2 + 48; if ($t145 < 0 || $t145 + 8 > $__astroPHP_N) __oob($t145);
$t146 = $l0 + 36; $t147 = unpack('P', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 8 > $__astroPHP_N) __oob($t146);
__st64($__astroPHP_M, $t146, $t147);
$t148 = $l2 + 56; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$t149 = $l0 + 44; $t150 = unpack('V', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0 + 32; $t152 = $l10; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l0 + 28; $t154 = $l4; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$t155 = $l0 + 24; $t156 = $l3; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
$t157 = $l0 + 16; $t158 = $l14; if ($t157 < 0 || $t157 + 8 > $__astroPHP_N) __oob($t157);
__st64($__astroPHP_M, $t157, $t158);
$t159 = $l0 + 12; $t160 = $l6; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255); $__astroPHP_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroPHP_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroPHP_M[$t159 + 3] = chr(($t160 >> 24) & 255);
$t161 = $l0 + 8; $t162 = $l5; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l11 + 4; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l3 = unpack('V', $__astroPHP_M, $t163)[1];
$t164 = $l1 + 24; $t165 = $l3; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l1 + 20; $t167 = ($l9 + 1) & 0xFFFFFFFF; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l1 + 56; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l1 = unpack('V', $__astroPHP_M, $t168)[1];
$t169 = $l0 + 4; $t170 = ($l3 + $l1) & 0xFFFFFFFF; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l0; $t172 = ($l1 + $l7) & 0xFFFFFFFF; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255); $__astroPHP_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroPHP_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroPHP_M[$t171 + 3] = chr(($t172 >> 24) & 255);
break 3;
} while (false);
$t173 = $l1 + 56; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$l3 = unpack('V', $__astroPHP_M, $t173)[1];
$t174 = $l1 + 24; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$t175 = C1656::f1656(($l3 + $l7) & 0xFFFFFFFF, ($l3 + (unpack('V', $__astroPHP_M, $t174)[1])) & 0xFFFFFFFF, 1116995, 12);
$l1 = $t175;
$t176 = $l0 + 8; $t177 = 4294967295; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l0; $t179 = $l1; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
break 2;
} while (false);
$t180 = $l0 + 8; $t181 = 4294967295; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l0; $t183 = $l3; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
