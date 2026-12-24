<?php
namespace AstroValidation;
function f1588($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
global $__hbG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l8 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l8;
do {
do {
do {
do {
do {
$t0 = ($l5 >= $l4);
if ($t0) { break 1; }
$l9 = ($l3 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t1 = $l9 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l10 = unpack('V', $__hbM, $t1)[1];
do {
do {
do {
do {
do {
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
do {
$t4 = $l0 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l11 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l11 < 8);
if ($t5) { break 1; }
f1551(($l8 + 24) & 0xFFFFFFFF, $l0, $l9);
$t6 = $l8 + 32; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l8 + 16; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l8 + 24; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l8 + 8; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l8 + 44; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l8 + 56; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 36; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l8 + 48; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = f1555(($l8 + 8) & 0xFFFFFFFF, $l9);
$t19 = $t18;
if ($t19) { break 4; }
f2953(1095412, 37, 1095452);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = ($l6 + 8) & 0xFFFFFFFF;
$t20 = $l6 + 8; if ($t20 + 4 > $__hbN) __oob($t20);
$l12 = unpack('V', $__hbM, $t20)[1];
$t21 = $l11;
if ($t21) { break 2; }
break 7;
} while (false);
$l9 = ($l6 + 8) & 0xFFFFFFFF;
$t22 = $l6 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$l12 = unpack('V', $__hbM, $t22)[1];
$t23 = $l0 + 4; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = ((unpack('V', $__hbM, $t23)[1]) === 0);
if ($t24) { break 6; }
} while (false);
$t25 = $l0 + 8; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l8 + 16; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; if ($t28 + 8 > $__hbN) __oob($t28);
$t29 = $l8 + 8; $t30 = unpack('P', $__hbM, $t28)[1]; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$l11 = ($l8 + 16) & 0xFFFFFFFF;
break 2;
} while (false);
$t31 = f1555(($l8 + 48) & 0xFFFFFFFF, $l9);
$t32 = ($t31 === 0);
if ($t32) { break 2; }
$t33 = $l8 + 56; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l8 + 32; $t35 = unpack('V', $__hbM, $t33)[1]; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l8 + 48; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l8 + 24; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
f1588(($l8 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
$t39 = $l8 + 16; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l8 + 32; $t41 = unpack('V', $__hbM, $t39)[1]; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l8 + 8; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l8 + 24; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
f1588(($l8 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, $l6, $l7);
break 6;
} while (false);
while (true) {
do {
do {
do {
do {
do {
$t45 = $l8 + 8; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = ((unpack('V', $__hbM, $t45)[1]) === 4294967295);
if ($t46) { break 1; }
$t47 = $l8 + 16; if ($t47 + 4 > $__hbN) __oob($t47);
$l5 = unpack('V', $__hbM, $t47)[1];
$t48 = ($l5 > 1);
if ($t48) { break 3; }
$t49 = ($l5 === 0);
if ($t49) { break 2; }
$t50 = $l8 + 12; if ($t50 + 4 > $__hbN) __oob($t50);
$l11 = unpack('V', $__hbM, $t50)[1];
break 4;
} while (false);
$t51 = $l8 + 12; if ($t51 + 4 > $__hbN) __oob($t51);
$t52 = unpack('V', $__hbM, $t51)[1];
if ($t52) { break 3; }
} while (false);
f2967(0, 0, 1095348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t53 = $l8 + 16; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l8 + 56; $t55 = unpack('V', $__hbM, $t53)[1]; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l8 + 8; if ($t56 + 8 > $__hbN) __oob($t56);
$t57 = $l8 + 48; $t58 = unpack('P', $__hbM, $t56)[1]; if ($t57 + 8 > $__hbN) __oob($t57);
__st64($__hbM, $t57, $t58);
f1587(($l8 + 24) & 0xFFFFFFFF, ($l8 + 48) & 0xFFFFFFFF, $l1);
$t59 = $l8 + 32; if ($t59 + 4 > $__hbN) __oob($t59);
$t60 = $l8 + 56; $t61 = unpack('V', $__hbM, $t59)[1]; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l8 + 24; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = $l8 + 48; $t64 = unpack('P', $__hbM, $t62)[1]; if ($t63 + 8 > $__hbN) __oob($t63);
__st64($__hbM, $t63, $t64);
$t65 = $l8 + 36; if ($t65 + 4 > $__hbN) __oob($t65);
$l4 = unpack('V', $__hbM, $t65)[1];
$l5 = $l2;
while (true) {
$t66 = ($l5 === 0);
if ($t66) { break 3; }
do {
$t67 = ($l7 === 0);
if ($t67) { break 1; }
$l3 = __divu($l4, $l7);
f133($l6, ($l4 - (__mul32($l3, $l7))) & 0xFFFFFFFF);
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
$l4 = $l3;
continue 2;
} while (false);
break;
}
f2996(1095380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t68 = $l11; if ($t68 + 4 > $__hbN) __oob($t68);
$l5 = unpack('V', $__hbM, $t68)[1];
do {
while (true) {
$t69 = ($l5 === 0);
if ($t69) { break 2; }
do {
$t70 = ($l7 === 0);
if ($t70) { break 1; }
$l4 = __divu($l5, $l7);
f133($l6, ($l5 - (__mul32($l4, $l7))) & 0xFFFFFFFF);
$l5 = $l4;
continue 2;
} while (false);
break;
}
f2996(1095364);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1473(($l8 + 8) & 0xFFFFFFFF);
$l5 = 0;
break 6;
} while (false);
$t71 = $l8 + 56; if ($t71 + 4 > $__hbN) __oob($t71);
$t72 = $l8 + 16; $t73 = unpack('V', $__hbM, $t71)[1]; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l8 + 48; if ($t74 + 8 > $__hbN) __oob($t74);
$t75 = $l8 + 8; $t76 = unpack('P', $__hbM, $t74)[1]; if ($t75 + 8 > $__hbN) __oob($t75);
__st64($__hbM, $t75, $t76);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2953(1095468, 37, 1095508);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l5, $l4, 1095396);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 1;
} while (false);
$l7 = ($l12 + (($l10 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
do {
$t77 = $l9; if ($t77 + 4 > $__hbN) __oob($t77);
$t78 = ((unpack('V', $__hbM, $t77)[1]) < $l7);
if ($t78) { break 1; }
$t79 = $l5;
if ($t79) { break 3; }
break 4;
} while (false);
f133($l6, 0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1473($l0);
} while (false);
$__hbG0 = ($l8 + 64) & 0xFFFFFFFF;
}

function f1589($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$l4 = __divu64($l3, $l2);
$s0 = __add64($l4, (((int)(((__sub64($l3, (__mul64($l4, $l2)))) !== 0)))));
return $s0;
} while (false);
f2995(1100036);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1590($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1481(($l2 + 20) & 0xFFFFFFFF, $l1);
do {
$t0 = $l2 + 24; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 28; if ($t2 + 4 > $__hbN) __oob($t2);
f122($l2, unpack('V', $__hbM, $t2)[1], 4, 4);
$t3 = $l2 + 16; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l2 + 8; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
f1480(($l2 + 8) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 8; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2957(1094084, 35, 1100004);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1591($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
$t0 = $l2 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = (((unpack('V', $__hbM, $t1)[1]) === 4294967294)) ? (unpack('V', $__hbM, $t0)[1]) : $l2;
$t2 = $l4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l4 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = $l4 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 1);
if ($t7) { break 2; }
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
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = (((unpack('V', $__hbM, $t9)[1]) === 4294967294)) ? (unpack('V', $__hbM, $t8)[1]) : $l1;
$t10 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) === 4294967295);
if ($t11) { break 1; }
$t12 = $l5 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ((unpack('V', $__hbM, $t12)[1]) === 0);
if ($t13) { break 2; }
break 3;
} while (false);
$t14 = $l5 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = unpack('V', $__hbM, $t14)[1];
if ($t15) { break 2; }
} while (false);
$t16 = 0 + 1094312; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('V', $__hbM, $t16)[1]; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = 0 + 1094304; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
break 2;
} while (false);
f1541(($l3 + 8) & 0xFFFFFFFF, $l4);
do {
do {
do {
do {
do {
$t22 = $l3 + 12; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = ((unpack('V', $__hbM, $t22)[1]) !== 1);
if ($t23) { break 1; }
$t24 = $l3 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = (unpack('V', $__hbM, $t24)[1]); if ($t25 + 4 > $__hbN) __oob($t25);
$l4 = unpack('V', $__hbM, $t25)[1];
f1494(($l3 + 68) & 0xFFFFFFFF, $l1);
$t26 = ($l4 !== 1);
if ($t26) { break 2; }
$t27 = $l3 + 76; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('V', $__hbM, $t27)[1]; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 68; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = 0 + 1094304; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l0 + 12; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = 0 + 1094312; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = $l0 + 20; $t38 = unpack('V', $__hbM, $t36)[1]; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
break 11;
} while (false);
$t39 = f1592($l5, $l4);
$t40 = $t39 & 255;
if ($t40 === 0) { break 4; } elseif ($t40 === 1) { break 3; } else { break 2; }
} while (false);
f1587(($l3 + 16) & 0xFFFFFFFF, ($l3 + 68) & 0xFFFFFFFF, $l4);
$t41 = $l0 + 12; $t42 = 4294967295; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 16; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l0; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
$t46 = $l3 + 24; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('V', $__hbM, $t46)[1]; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l3 + 28; if ($t49 + 4 > $__hbN) __oob($t49);
$l1 = unpack('V', $__hbM, $t49)[1];
$t50 = $l0 + 20; $t51 = $l1; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0 + 16; $t53 = (int)(($l1 !== 0)); if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
break 9;
} while (false);
f1494(($l0 + 12) & 0xFFFFFFFF, $l1);
$t54 = 0 + 1094312; if ($t54 + 4 > $__hbN) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('V', $__hbM, $t54)[1]; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = 0 + 1094304; if ($t57 + 8 > $__hbN) __oob($t57);
$t58 = $l0; $t59 = unpack('P', $__hbM, $t57)[1]; if ($t58 + 8 > $__hbN) __oob($t58);
__st64($__hbM, $t58, $t59);
break 8;
} while (false);
$t60 = f1522($l4);
$l5 = $t60;
$t61 = ($l5 === 0);
if ($t61) { break 4; }
$t62 = $l5; if ($t62 + 4 > $__hbN) __oob($t62);
$l6 = unpack('V', $__hbM, $t62)[1];
$l5 = __clz32($l6);
$t63 = $l5;
if ($t63) { break 3; }
f1593($l0, $l1, $l4);
break 7;
} while (false);
$t64 = 0 + 1094128; if ($t64 + 4 > $__hbN) __oob($t64);
$t65 = $l0 + 8; $t66 = unpack('V', $__hbM, $t64)[1]; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = 0 + 1094120; if ($t67 + 8 > $__hbN) __oob($t67);
$t68 = $l0; $t69 = unpack('P', $__hbM, $t67)[1]; if ($t68 + 8 > $__hbN) __oob($t68);
__st64($__hbM, $t68, $t69);
} while (false);
$t70 = 0 + 1094312; if ($t70 + 4 > $__hbN) __oob($t70);
$t71 = $l0 + 20; $t72 = unpack('V', $__hbM, $t70)[1]; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = 0 + 1094304; if ($t73 + 8 > $__hbN) __oob($t73);
$t74 = $l0 + 12; $t75 = unpack('P', $__hbM, $t73)[1]; if ($t74 + 8 > $__hbN) __oob($t74);
__st64($__hbM, $t74, $t75);
f1488($l2);
f1488($l1);
break 6;
} while (false);
f1495(($l3 + 68) & 0xFFFFFFFF, $l1, $l5);
f1495(($l3 + 32) & 0xFFFFFFFF, $l2, $l5);
f1593(($l3 + 44) & 0xFFFFFFFF, ($l3 + 68) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
do {
do {
$t76 = $l3 + 60; if ($t76 + 4 > $__hbN) __oob($t76);
$l2 = unpack('V', $__hbM, $t76)[1];
$l1 = ($l3 + 56) & 0xFFFFFFFF;
$t77 = $l3 + 56; if ($t77 + 4 > $__hbN) __oob($t77);
$l4 = (int)(((unpack('V', $__hbM, $t77)[1]) === 4294967294));
$t78 = (($l4) ? $l2 : $l1); if ($t78 + 4 > $__hbN) __oob($t78);
$t79 = ((unpack('V', $__hbM, $t78)[1]) === 4294967295);
if ($t79) { break 1; }
$t80 = (($l4) ? (($l2 + 8) & 0xFFFFFFFF) : (($l3 + 64) & 0xFFFFFFFF)); if ($t80 + 4 > $__hbN) __oob($t80);
$t81 = unpack('V', $__hbM, $t80)[1];
if ($t81) { break 2; }
break 4;
} while (false);
$t82 = (($l4) ? (($l2 + 4) & 0xFFFFFFFF) : (($l3 + 60) & 0xFFFFFFFF)); if ($t82 + 4 > $__hbN) __oob($t82);
$t83 = ((unpack('V', $__hbM, $t82)[1]) !== 1);
if ($t83) { break 3; }
} while (false);
f1499(($l3 + 68) & 0xFFFFFFFF, $l1, (int)(($l6 === 0)), ($l6) ? $l5 : 0);
break 3;
} while (false);
f2988(1095540);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1494(($l3 + 68) & 0xFFFFFFFF, $l1);
} while (false);
$t84 = $l3 + 52; if ($t84 + 4 > $__hbN) __oob($t84);
$t85 = $l0 + 8; $t86 = unpack('V', $__hbM, $t84)[1]; if ($t85 + 4 > $__hbN) __oob($t85);
$__hbM[$t85] = chr($t86 & 255); $__hbM[$t85 + 1] = chr(($t86 >> 8) & 255); $__hbM[$t85 + 2] = chr(($t86 >> 16) & 255); $__hbM[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 44; if ($t87 + 8 > $__hbN) __oob($t87);
$t88 = $l0; $t89 = unpack('P', $__hbM, $t87)[1]; if ($t88 + 8 > $__hbN) __oob($t88);
__st64($__hbM, $t88, $t89);
$t90 = $l3 + 68; if ($t90 + 8 > $__hbN) __oob($t90);
$t91 = $l0 + 12; $t92 = unpack('P', $__hbM, $t90)[1]; if ($t91 + 8 > $__hbN) __oob($t91);
__st64($__hbM, $t91, $t92);
$t93 = $l3 + 76; if ($t93 + 4 > $__hbN) __oob($t93);
$t94 = $l0 + 20; $t95 = unpack('V', $__hbM, $t93)[1]; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
f1473(($l3 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
f1488($l2);
} while (false);
$__hbG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2957(1095556, 51, 1095584);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1592($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1541(($l2 + 8) & 0xFFFFFFFF, $l0);
f1541($l2, $l1);
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f1563(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
$l0 = $t4;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f1593($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l3 = ($__hbG0 - 144) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = (((unpack('V', $__hbM, $t1)[1]) === 4294967294)) ? (unpack('V', $__hbM, $t0)[1]) : $l1;
$t2 = $l4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l4 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l5 < 129);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l6 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l6 > 64);
if ($t9) { break 2; }
} while (false);
f1494(($l3 + 88) & 0xFFFFFFFF, $l1);
f1541(($l3 + 40) & 0xFFFFFFFF, $l2);
$t10 = $l3 + 44; if ($t10 + 4 > $__hbN) __oob($t10);
$l7 = unpack('V', $__hbM, $t10)[1];
$l1 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t11 = ($l7 === 0);
if ($t11) { break 2; }
$l2 = ($l7 + 4294967294) & 0xFFFFFFFF;
$t12 = ($l7 !== 1);
if ($t12) { break 3; }
f2967($l2, 1, 1095616);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l3 + 76) & 0xFFFFFFFF;
f1515(($l3 + 120) & 0xFFFFFFFF, $l4);
$l5 = __clz32($l5);
$t13 = (2 << (($l5 ^ 31) & 31)) & 0xFFFFFFFF;
$l5 = 2147483648 >> ($l5 & 31);
$l5 = (($l6 > $l5)) ? $t13 : $l5;
f1594(($l3 + 64) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l5);
$t14 = $l3 + 72; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l3 + 56; $t16 = unpack('V', $__hbM, $t14)[1]; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3 + 64; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l3 + 48; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
do {
do {
$t20 = f1559(($l3 + 48) & 0xFFFFFFFF, $l2);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = $l3 + 72; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l3 + 96; $t24 = unpack('V', $__hbM, $t22)[1]; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 64; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l3 + 88; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$t28 = $l8 + 8; if ($t28 + 4 > $__hbN) __oob($t28);
$t29 = $l3 + 112; $t30 = unpack('V', $__hbM, $t28)[1]; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l8; if ($t31 + 8 > $__hbN) __oob($t31);
$t32 = $l3 + 104; $t33 = unpack('P', $__hbM, $t31)[1]; if ($t32 + 8 > $__hbN) __oob($t32);
__st64($__hbM, $t32, $t33);
f1515(($l3 + 120) & 0xFFFFFFFF, $l2);
f1595($l0, ($l3 + 88) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, ($l3 + 120) & 0xFFFFFFFF, $l5);
break 2;
} while (false);
f1515(($l3 + 88) & 0xFFFFFFFF, $l4);
f1515(($l3 + 104) & 0xFFFFFFFF, $l2);
$t34 = 0 + 1094312; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = $l3 + 128; $t36 = unpack('V', $__hbM, $t34)[1]; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = 0 + 1094304; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l3 + 120; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
f1595($l0, ($l3 + 120) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF, ($l5 << (1 & 31)) & 0xFFFFFFFF);
f1473($l8);
f1473(($l3 + 64) & 0xFFFFFFFF);
} while (false);
f1488($l1);
break 3;
} while (false);
f2967($l1, 0, 1095600);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l3 + 40; if ($t40 + 4 > $__hbN) __oob($t40);
$l9 = unpack('V', $__hbM, $t40)[1];
$t41 = (($l9 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t41 + 4 > $__hbN) __oob($t41);
$l10 = unpack('V', $__hbM, $t41)[1];
$l1 = ($l9 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
$t42 = $l3 + 88; if ($t42 + 4 > $__hbN) __oob($t42);
$t43 = ((unpack('V', $__hbM, $t42)[1]) === 4294967295);
if ($t43) { break 1; }
$t44 = $l3 + 96; if ($t44 + 4 > $__hbN) __oob($t44);
$l2 = unpack('V', $__hbM, $t44)[1];
break 2;
} while (false);
$t45 = $l3 + 92; if ($t45 + 4 > $__hbN) __oob($t45);
$l2 = unpack('V', $__hbM, $t45)[1];
} while (false);
$t46 = $l1; if ($t46 + 4 > $__hbN) __oob($t46);
$l16 = unpack('V', $__hbM, $t46)[1];
$l11 = ((($l2 - $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
f1483(($l3 + 104) & 0xFFFFFFFF, 0, $l11);
$l17 = $l10;
$l18 = $l17 << (32 & 63);
$l12 = ((($l3 + 104) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l13 = ((($l3 + 88) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$l14 = 0;
do {
while (true) {
do {
do {
do {
do {
do {
$t47 = ($l11 === 0);
if ($t47) { break 1; }
$t48 = f1522(($l3 + 88) & 0xFFFFFFFF);
$l1 = $t48;
$t49 = ($l1 === 0);
if ($t49) { break 4; }
do {
$t50 = $l3 + 88; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = ((unpack('V', $__hbM, $t50)[1]) !== 4294967295);
if ($t51) { break 1; }
$t52 = $l3 + 92; if ($t52 + 4 > $__hbN) __oob($t52);
$l2 = unpack('V', $__hbM, $t52)[1];
$l4 = $l2 | 4294967294;
break 10;
} while (false);
$t53 = $l3 + 96; if ($t53 + 4 > $__hbN) __oob($t53);
$l2 = unpack('V', $__hbM, $t53)[1];
$l4 = ($l2 + 4294967294) & 0xFFFFFFFF;
$t54 = ($l2 <= 1);
if ($t54) { break 9; }
$t55 = $l1; if ($t55 + 4 > $__hbN) __oob($t55);
$l1 = unpack('V', $__hbM, $t55)[1];
$t56 = $l3 + 92; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = (((unpack('V', $__hbM, $t56)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t57 + 4 > $__hbN) __oob($t57);
$l19 = unpack('V', $__hbM, $t57)[1];
$t58 = ($l14 < $l10);
if ($t58) { break 2; }
$l20 = __add64($l1, $l14);
$l6 = 4294967295;
break 3;
} while (false);
do {
do {
$t59 = $l14;
if ($t59) { break 1; }
f1529(($l3 + 88) & 0xFFFFFFFF);
break 2;
} while (false);
f1523(($l3 + 88) & 0xFFFFFFFF, $l14);
f1526(($l3 + 88) & 0xFFFFFFFF);
} while (false);
f1529(($l3 + 104) & 0xFFFFFFFF);
$t60 = $l3 + 112; if ($t60 + 4 > $__hbN) __oob($t60);
$t61 = $l0 + 8; $t62 = unpack('V', $__hbM, $t60)[1]; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 104; if ($t63 + 8 > $__hbN) __oob($t63);
$t64 = $l0; $t65 = unpack('P', $__hbM, $t63)[1]; if ($t64 + 8 > $__hbN) __oob($t64);
__st64($__hbM, $t64, $t65);
$t66 = $l3 + 88; if ($t66 + 8 > $__hbN) __oob($t66);
$t67 = $l0 + 12; $t68 = unpack('P', $__hbM, $t66)[1]; if ($t67 + 8 > $__hbN) __oob($t67);
__st64($__hbM, $t67, $t68);
$t69 = $l3 + 96; if ($t69 + 4 > $__hbN) __oob($t69);
$t70 = $l0 + 20; $t71 = unpack('V', $__hbM, $t69)[1]; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
break 7;
} while (false);
f1596(($l3 + 32) & 0xFFFFFFFF, $l14, $l1, $l10);
$t72 = $l3 + 36; if ($t72 + 4 > $__hbN) __oob($t72);
$l20 = unpack('V', $__hbM, $t72)[1];
$t73 = $l3 + 32; if ($t73 + 4 > $__hbN) __oob($t73);
$l6 = unpack('V', $__hbM, $t73)[1];
} while (false);
$l11 = ($l11 + 4294967295) & 0xFFFFFFFF;
$l19 = ($l20 << (32 & 63)) | $l19;
while (true) {
do {
do {
$t74 = __ltu64(4294967295, $l20);
if ($t74) { break 1; }
$t75 = __ltu64($l19, (__mul64($l6, $l16)));
if ($t75) { break 2; }
} while (false);
$l4 = 4294967295;
$t76 = $l3 + 92; if ($t76 + 4 > $__hbN) __oob($t76);
$l1 = unpack('V', $__hbM, $t76)[1];
$t77 = $l3 + 88; if ($t77 + 4 > $__hbN) __oob($t77);
$l2 = (int)(((unpack('V', $__hbM, $t77)[1]) === 4294967295));
$t78 = $l3 + 96; if ($t78 + 4 > $__hbN) __oob($t78);
f1557(($l3 + 24) & 0xFFFFFFFF, $l11, ($l2) ? (($l1 & 1) ? $l13 : 4) : $l1, ($l2) ? $l1 : (unpack('V', $__hbM, $t78)[1]), 1095664);
$t79 = $l3 + 24; if ($t79 + 4 > $__hbN) __oob($t79);
$l1 = unpack('V', $__hbM, $t79)[1];
$t80 = $l3 + 28; if ($t80 + 4 > $__hbN) __oob($t80);
f1506(($l3 + 120) & 0xFFFFFFFF, $l1, ($l1 + (((unpack('V', $__hbM, $t80)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l9, $l7);
$t81 = $l3 + 140; if ($t81 + 4 > $__hbN) __oob($t81);
$l1 = unpack('V', $__hbM, $t81)[1];
$t82 = $l3 + 136; if ($t82 + 4 > $__hbN) __oob($t82);
$l5 = unpack('V', $__hbM, $t82)[1];
$l2 = ($l1 - $l5) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? 0 : $l2;
$l1 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t83 = $l3 + 128; if ($t83 + 4 > $__hbN) __oob($t83);
$l8 = unpack('V', $__hbM, $t83)[1];
$t84 = $l3 + 120; if ($t84 + 4 > $__hbN) __oob($t84);
$l15 = unpack('V', $__hbM, $t84)[1];
$l19 = $l6;
do {
while (true) {
$t85 = ($l2 === 0);
if ($t85) { break 2; }
$l5 = ($l15 + $l1) & 0xFFFFFFFF;
$t86 = $l5; if ($t86 + 4 > $__hbN) __oob($t86);
$t87 = (($l8 + $l1) & 0xFFFFFFFF); if ($t87 + 4 > $__hbN) __oob($t87);
$l20 = __add64((__sub64((__add64($l4, (unpack('V', $__hbM, $t86)[1]))), (__mul64($l19, (unpack('V', $__hbM, $t87)[1]))))), -8589934591);
$t88 = $l5; $t89 = $l20; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$l4 = ((__shru64($l20, 32)) & 0xFFFFFFFF);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t90 = ($l14 >= ($l4 ^ 4294967295));
if ($t90) { break 1; }
$t91 = $l3 + 92; if ($t91 + 4 > $__hbN) __oob($t91);
$l1 = unpack('V', $__hbM, $t91)[1];
$t92 = $l3 + 88; if ($t92 + 4 > $__hbN) __oob($t92);
$l2 = (int)(((unpack('V', $__hbM, $t92)[1]) === 4294967295));
$t93 = $l3 + 96; if ($t93 + 4 > $__hbN) __oob($t93);
f1557(($l3 + 16) & 0xFFFFFFFF, $l11, ($l2) ? (($l1 & 1) ? $l13 : 4) : $l1, ($l2) ? $l1 : (unpack('V', $__hbM, $t93)[1]), 1095680);
$t94 = $l3 + 16; if ($t94 + 4 > $__hbN) __oob($t94);
$t95 = $l3 + 20; if ($t95 + 4 > $__hbN) __oob($t95);
$t96 = f1582(unpack('V', $__hbM, $t94)[1], unpack('V', $__hbM, $t95)[1], $l9, $l7);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
do {
$t97 = $l3 + 104; if ($t97 + 4 > $__hbN) __oob($t97);
$t98 = ((unpack('V', $__hbM, $t97)[1]) === 4294967295);
if ($t98) { break 1; }
$t99 = $l3 + 112; if ($t99 + 4 > $__hbN) __oob($t99);
$l1 = unpack('V', $__hbM, $t99)[1];
$t100 = $l3 + 108; if ($t100 + 4 > $__hbN) __oob($t100);
$l2 = unpack('V', $__hbM, $t100)[1];
break 5;
} while (false);
$l1 = 1;
$l2 = $l12;
$t101 = $l3 + 108; if ($t101 + 4 > $__hbN) __oob($t101);
$t102 = ((unpack('V', $__hbM, $t101)[1]) === 1);
if ($t102) { break 4; }
$l1 = 0;
break 6;
} while (false);
$l19 = __add64($l19, $l18);
$l20 = __add64($l20, $l17);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1095632);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t103 = ($l11 >= $l1);
if ($t103) { break 2; }
$t104 = (($l2 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t105 = $l6; if ($t104 + 4 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255); $__hbM[$t104 + 1] = chr(($t105 >> 8) & 255); $__hbM[$t104 + 2] = chr(($t105 >> 16) & 255); $__hbM[$t104 + 3] = chr(($t105 >> 24) & 255);
f1521(($l3 + 8) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF);
$t106 = $l3 + 12; if ($t106 + 4 > $__hbN) __oob($t106);
$l14 = unpack('V', $__hbM, $t106)[1];
$t107 = $l3 + 8; if ($t107 + 4 > $__hbN) __oob($t107);
$t108 = (unpack('V', $__hbM, $t107)[1]) & 1;
if ($t108) { continue 1; }
break;
}
f2988(1095712);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l11, $l1, 1095696);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l3 + 144) & 0xFFFFFFFF;
return;
} while (false);
f2967($l4, $l2, 1095648);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1594($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
} while (false);
do {
do {
$t4 = ($l4 <= $l2);
if ($t4) { break 1; }
f1541(($l3 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l3 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l3 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
f1557($l3, $l2, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1], 1099872);
$t7 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l3 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
f1517(($l3 + 20) & 0xFFFFFFFF, unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1]);
f1529(($l3 + 20) & 0xFFFFFFFF);
f1528($l1, $l2);
f1529($l1);
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 20; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 12; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l3 + 20; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l3 + 28; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l0 + 8; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
break 2;
} while (false);
$t21 = $l1 + 8; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l0 + 20; $t23 = unpack('V', $__hbM, $t21)[1]; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l0 + 12; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = 0 + 1094304; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l0; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = 0 + 1094312; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l0 + 8; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1595($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l5 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
$t0 = ($l4 < 65);
if ($t0) { break 1; }
do {
$l6 = $l4 << (5 & 63);
$t1 = f1550($l3);
$l7 = $t1;
$t2 = ($l6 !== $l7);
if ($t2) { break 1; }
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l5 + 72; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l5 + 64; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l3 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l5 + 88; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l5 + 80; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
f1601($l0, ($l5 + 64) & 0xFFFFFFFF, $l2, ($l5 + 80) & 0xFFFFFFFF, $l4);
break 4;
} while (false);
$l6 = __sub64($l6, $l7);
f1558(($l5 + 4) & 0xFFFFFFFF, $l3, $l6);
f1600(($l5 + 80) & 0xFFFFFFFF, $l1, $l2, $l4);
f1558(($l5 + 64) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF, $l6);
f1594(($l5 + 16) & 0xFFFFFFFF, ($l5 + 64) & 0xFFFFFFFF, $l4);
$t15 = $l5 + 36; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l5 + 88; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l5 + 28; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l5 + 80; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
f1601(($l5 + 40) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, ($l5 + 80) & 0xFFFFFFFF, ($l5 + 4) & 0xFFFFFFFF, $l4);
f1498(($l0 + 12) & 0xFFFFFFFF, ($l5 + 52) & 0xFFFFFFFF, $l6);
$t21 = $l5 + 48; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('V', $__hbM, $t21)[1]; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l5 + 40; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l0; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
break 2;
} while (false);
f1600(($l5 + 80) & 0xFFFFFFFF, $l1, $l2, $l4);
f1598($l0, ($l5 + 80) & 0xFFFFFFFF, $l3);
} while (false);
f1473($l1);
} while (false);
$__hbG0 = ($l5 + 96) & 0xFFFFFFFF;
}

function f1596($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$l4 = $l2;
$l5 = $l3;
$l6 = __divu64((($l1 << (32 & 63)) | $l4), $l5);
$t1 = $l0; $t2 = $l6; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 4; $t4 = __sub64($l4, (__mul64($l6, $l5))); if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
return;
} while (false);
f2995(1095744);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1597($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 24; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 28; $t3 = (($l1 << (16 & 31)) & 0xFFFFFFFF) | ($l2 >> (16 & 31)); if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f1599(($l4 + 16) & 0xFFFFFFFF, ($l4 + 28) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t4 = $l4 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4 + 20; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l4 + 28; $t7 = (((unpack('V', $__hbM, $t5)[1]) << (16 & 31)) & 0xFFFFFFFF) | ($l2 & 65535); if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f1599(($l4 + 8) & 0xFFFFFFFF, ($l4 + 28) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t8 = $l4 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 4; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l2 | (($l3 << (16 & 31)) & 0xFFFFFFFF); if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f1598($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l3 + 8; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l3; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l3 + 24; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l3 + 16; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
f1591($l0, $l3, ($l3 + 16) & 0xFFFFFFFF);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1599($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
$t0 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$l3 = __divu($l1, $l2);
$t3 = $l0; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = ($l1 - (__mul32($l3, $l2))) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
return;
} while (false);
f2995(1100020);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1600($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l4 + 16; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l4 + 8; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
do {
do {
$t6 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
break 2;
} while (false);
$t9 = $l1 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
} while (false);
$l5 = ($l5 + $l3) & 0xFFFFFFFF;
do {
do {
$t10 = $l4 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) === 4294967295);
if ($t11) { break 1; }
$t12 = $l4 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
f1479(($l4 + 8) & 0xFFFFFFFF, ($l5 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF);
break 2;
} while (false);
$t13 = ($l5 < 2);
if ($t13) { break 1; }
$t14 = $l4 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l6 = unpack('V', $__hbM, $t14)[1];
f1471(($l4 + 20) & 0xFFFFFFFF, $l5);
do {
$t15 = ($l6 === 0);
if ($t15) { break 1; }
$t16 = $l4 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
f1472(($l4 + 20) & 0xFFFFFFFF, unpack('V', $__hbM, $t16)[1]);
} while (false);
f1473($l2);
$t17 = $l4 + 28; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l4 + 16; $t19 = unpack('V', $__hbM, $t17)[1]; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l4 + 20; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l4 + 8; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
} while (false);
f1524(($l4 + 8) & 0xFFFFFFFF, $l3);
f1541($l4, $l1);
$t23 = $l4; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l4 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
f1519(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t23)[1], unpack('V', $__hbM, $t24)[1]);
f1529(($l4 + 8) & 0xFFFFFFFF);
$t25 = $l4 + 16; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('V', $__hbM, $t25)[1]; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l4 + 8; if ($t28 + 8 > $__hbN) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__hbM, $t28)[1]; if ($t29 + 8 > $__hbN) __oob($t29);
__st64($__hbM, $t29, $t30);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f1601($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 208) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l4 = $l4 >> (1 & 31);
f1594(($l5 + 16) & 0xFFFFFFFF, $l1, $l4);
$t0 = $l5 + 36; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l5 + 8; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l5 + 28; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l5; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
f1594(($l5 + 40) & 0xFFFFFFFF, $l2, $l4);
f1594(($l5 + 168) & 0xFFFFFFFF, $l3, $l4);
f1515(($l5 + 104) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF);
f1515(($l5 + 192) & 0xFFFFFFFF, ((($l5 + 168) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF);
f1602(($l5 + 80) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF, $l5, ($l5 + 40) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF, ($l5 + 192) & 0xFFFFFFFF, $l4);
$t6 = $l5 + 88; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l5 + 72; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 80; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l5 + 64; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
f1594(($l5 + 120) & 0xFFFFFFFF, ((($l5 + 80) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF, $l4);
$t12 = $l5 + 140; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l5 + 112; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 132; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l5 + 104; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l5 + 188; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l5 + 200; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 180; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l5 + 192; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
f1602(($l5 + 144) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF, ($l5 + 104) & 0xFFFFFFFF, ((($l5 + 40) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, ($l5 + 192) & 0xFFFFFFFF, $l4);
f1600($l0, ($l5 + 64) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF, $l4);
$t24 = $l5 + 164; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l0 + 20; $t26 = unpack('V', $__hbM, $t24)[1]; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l5 + 156; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l0 + 12; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
f1473(($l5 + 64) & 0xFFFFFFFF);
$__hbG0 = ($l5 + 208) & 0xFFFFFFFF;
}

function f1602($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l7 = ($__hbG0 - 144) & 0xFFFFFFFF;
$__hbG0 = $l7;
do {
do {
$t0 = f1555($l1, $l4);
$t1 = $t0;
if ($t1) { break 1; }
f1483(($l7 + 8) & 0xFFFFFFFF, 4294967295, $l6);
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l7 + 136; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l7 + 128; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
f1560(($l7 + 128) & 0xFFFFFFFF, $l4);
$t8 = $l7 + 136; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l7 + 120; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7 + 128; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l7 + 112; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
f1600(($l7 + 128) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, $l2, $l6);
f1513(($l7 + 128) & 0xFFFFFFFF, $l4);
$t14 = $l7 + 136; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l7 + 32; $t16 = unpack('V', $__hbM, $t14)[1]; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7 + 128; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l7 + 24; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
f1473(($l7 + 112) & 0xFFFFFFFF);
$t20 = $l7 + 128; $t21 = 4294967294; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l7 + 132; $t23 = $l5; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
f1492(($l7 + 112) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, ($l6 << (5 & 31)) & 0xFFFFFFFF);
f1560(($l7 + 112) & 0xFFFFFFFF, $l5);
$t24 = $l7 + 120; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l7 + 48; $t26 = unpack('V', $__hbM, $t24)[1]; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l7 + 112; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l7 + 40; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
break 2;
} while (false);
f1515(($l7 + 112) & 0xFFFFFFFF, $l4);
$t30 = $l1 + 8; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = $l7 + 136; $t32 = unpack('V', $__hbM, $t30)[1]; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l7 + 128; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
f1595(($l7 + 52) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF, $l2, ($l7 + 112) & 0xFFFFFFFF, $l6);
$t36 = $l7 + 52; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l7 + 8; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
$t39 = $l7 + 60; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = $l7 + 16; $t41 = unpack('V', $__hbM, $t39)[1]; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l7 + 64; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l7 + 24; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l7 + 72; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = $l7 + 32; $t47 = unpack('V', $__hbM, $t45)[1]; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
f1509(($l7 + 40) & 0xFFFFFFFF, ($l7 + 8) & 0xFFFFFFFF, $l5);
} while (false);
f1600(($l7 + 76) & 0xFFFFFFFF, ($l7 + 24) & 0xFFFFFFFF, $l3, $l6);
do {
do {
$t48 = f1555(($l7 + 76) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF);
$t49 = $t48;
if ($t49) { break 1; }
$t50 = $l7 + 16; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = $l7 + 96; $t52 = unpack('V', $__hbM, $t50)[1]; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l7 + 8; if ($t53 + 8 > $__hbN) __oob($t53);
$t54 = $l7 + 88; $t55 = unpack('P', $__hbM, $t53)[1]; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
$t56 = $l7 + 84; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = $l7 + 120; $t58 = unpack('V', $__hbM, $t56)[1]; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l7 + 76; if ($t59 + 8 > $__hbN) __oob($t59);
$t60 = $l7 + 112; $t61 = unpack('P', $__hbM, $t59)[1]; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
$t62 = $l7 + 48; if ($t62 + 4 > $__hbN) __oob($t62);
$t63 = $l7 + 136; $t64 = unpack('V', $__hbM, $t62)[1]; if ($t63 + 4 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255); $__hbM[$t63 + 1] = chr(($t64 >> 8) & 255); $__hbM[$t63 + 2] = chr(($t64 >> 16) & 255); $__hbM[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l7 + 40; if ($t65 + 8 > $__hbN) __oob($t65);
$t66 = $l7 + 128; $t67 = unpack('P', $__hbM, $t65)[1]; if ($t66 + 8 > $__hbN) __oob($t66);
__st64($__hbM, $t66, $t67);
f1556(($l7 + 100) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
$t68 = $l7 + 96; if ($t68 + 4 > $__hbN) __oob($t68);
$t69 = $l0 + 8; $t70 = unpack('V', $__hbM, $t68)[1]; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l7 + 88; if ($t71 + 8 > $__hbN) __oob($t71);
$t72 = $l0; $t73 = unpack('P', $__hbM, $t71)[1]; if ($t72 + 8 > $__hbN) __oob($t72);
__st64($__hbM, $t72, $t73);
$t74 = $l7 + 100; if ($t74 + 8 > $__hbN) __oob($t74);
$t75 = $l0 + 12; $t76 = unpack('P', $__hbM, $t74)[1]; if ($t75 + 8 > $__hbN) __oob($t75);
__st64($__hbM, $t75, $t76);
$t77 = $l7 + 108; if ($t77 + 4 > $__hbN) __oob($t77);
$t78 = $l0 + 20; $t79 = unpack('V', $__hbM, $t77)[1]; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
f1473(($l7 + 24) & 0xFFFFFFFF);
f1473($l5);
break 2;
} while (false);
$t80 = $l5 + 8; if ($t80 + 4 > $__hbN) __oob($t80);
$t81 = $l7 + 136; $t82 = unpack('V', $__hbM, $t80)[1]; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l5; if ($t83 + 8 > $__hbN) __oob($t83);
$t84 = $l7 + 128; $t85 = unpack('P', $__hbM, $t83)[1]; if ($t84 + 8 > $__hbN) __oob($t84);
__st64($__hbM, $t84, $t85);
f1600(($l7 + 112) & 0xFFFFFFFF, $l4, ($l7 + 128) & 0xFFFFFFFF, $l6);
f1603(($l7 + 8) & 0xFFFFFFFF, 1);
f1513(($l7 + 76) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF);
do {
$t86 = f1555(($l7 + 76) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF);
$t87 = ($t86 === 0);
if ($t87) { break 1; }
f1603(($l7 + 8) & 0xFFFFFFFF, 1);
f1513(($l7 + 76) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF);
} while (false);
f1473(($l7 + 112) & 0xFFFFFFFF);
$t88 = $l7 + 16; if ($t88 + 4 > $__hbN) __oob($t88);
$t89 = $l7 + 96; $t90 = unpack('V', $__hbM, $t88)[1]; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l7 + 8; if ($t91 + 8 > $__hbN) __oob($t91);
$t92 = $l7 + 88; $t93 = unpack('P', $__hbM, $t91)[1]; if ($t92 + 8 > $__hbN) __oob($t92);
__st64($__hbM, $t92, $t93);
$t94 = $l7 + 84; if ($t94 + 4 > $__hbN) __oob($t94);
$t95 = $l7 + 120; $t96 = unpack('V', $__hbM, $t94)[1]; if ($t95 + 4 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255); $__hbM[$t95 + 1] = chr(($t96 >> 8) & 255); $__hbM[$t95 + 2] = chr(($t96 >> 16) & 255); $__hbM[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l7 + 76; if ($t97 + 8 > $__hbN) __oob($t97);
$t98 = $l7 + 112; $t99 = unpack('P', $__hbM, $t97)[1]; if ($t98 + 8 > $__hbN) __oob($t98);
__st64($__hbM, $t98, $t99);
$t100 = $l7 + 48; if ($t100 + 4 > $__hbN) __oob($t100);
$t101 = $l7 + 136; $t102 = unpack('V', $__hbM, $t100)[1]; if ($t101 + 4 > $__hbN) __oob($t101);
$__hbM[$t101] = chr($t102 & 255); $__hbM[$t101 + 1] = chr(($t102 >> 8) & 255); $__hbM[$t101 + 2] = chr(($t102 >> 16) & 255); $__hbM[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l7 + 40; if ($t103 + 8 > $__hbN) __oob($t103);
$t104 = $l7 + 128; $t105 = unpack('P', $__hbM, $t103)[1]; if ($t104 + 8 > $__hbN) __oob($t104);
__st64($__hbM, $t104, $t105);
f1556(($l7 + 100) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, ($l7 + 128) & 0xFFFFFFFF);
$t106 = $l7 + 96; if ($t106 + 4 > $__hbN) __oob($t106);
$t107 = $l0 + 8; $t108 = unpack('V', $__hbM, $t106)[1]; if ($t107 + 4 > $__hbN) __oob($t107);
$__hbM[$t107] = chr($t108 & 255); $__hbM[$t107 + 1] = chr(($t108 >> 8) & 255); $__hbM[$t107 + 2] = chr(($t108 >> 16) & 255); $__hbM[$t107 + 3] = chr(($t108 >> 24) & 255);
$t109 = $l7 + 88; if ($t109 + 8 > $__hbN) __oob($t109);
$t110 = $l0; $t111 = unpack('P', $__hbM, $t109)[1]; if ($t110 + 8 > $__hbN) __oob($t110);
__st64($__hbM, $t110, $t111);
$t112 = $l7 + 100; if ($t112 + 8 > $__hbN) __oob($t112);
$t113 = $l0 + 12; $t114 = unpack('P', $__hbM, $t112)[1]; if ($t113 + 8 > $__hbN) __oob($t113);
__st64($__hbM, $t113, $t114);
$t115 = $l7 + 108; if ($t115 + 4 > $__hbN) __oob($t115);
$t116 = $l0 + 20; $t117 = unpack('V', $__hbM, $t115)[1]; if ($t116 + 4 > $__hbN) __oob($t116);
$__hbM[$t116] = chr($t117 & 255); $__hbM[$t116 + 1] = chr(($t117 >> 8) & 255); $__hbM[$t116 + 2] = chr(($t117 >> 16) & 255); $__hbM[$t116 + 3] = chr(($t117 >> 24) & 255);
f1473(($l7 + 24) & 0xFFFFFFFF);
} while (false);
f1473($l4);
$__hbG0 = ($l7 + 144) & 0xFFFFFFFF;
}

function f1603($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1541($l2, $l0);
$t0 = $l2 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 12; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f1564($l4, $l3, ($l2 + 12) & 0xFFFFFFFF, 1);
f1529($l0);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1604($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
f1515($l0, $l1);
$t1 = $l0 + 12; $t2 = $l2; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
}

function f1605($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
} while (false);
do {
do {
$t4 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l5 = unpack('V', $__hbM, $t6)[1];
break 2;
} while (false);
$t7 = $l2 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
} while (false);
do {
do {
$t8 = ($l4 >= $l5);
if ($t8) { break 1; }
f1515(($l3 + 4) & 0xFFFFFFFF, $l2);
f1513(($l3 + 4) & 0xFFFFFFFF, $l1);
$t9 = $l3 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 4; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
break 2;
} while (false);
f1515(($l3 + 4) & 0xFFFFFFFF, $l1);
f1513(($l3 + 4) & 0xFFFFFFFF, $l2);
$t15 = $l3 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 4; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l0; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1606($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1515(($l3 + 4) & 0xFFFFFFFF, $l1);
f1560(($l3 + 4) & 0xFFFFFFFF, $l2);
$t0 = $l3 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3 + 4; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1607($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 === 0);
if ($t2) { break 1; }
do {
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l2 = unpack('V', $__hbM, $t3)[1];
$t4 = $l0 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = $l3 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l2 === $l4);
if ($t6) { break 1; }
do {
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t7 = ($l1 === 0);
if ($t7) { break 1; }
$t8 = $l3 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
__copy($__hbM, ($l5 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l5 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1);
} while (false);
$t9 = $l0 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
} while (false);
$t10 = $l3 + 8; $t11 = ($l1 + $l4) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
}

function f1608($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l0 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 2; }
} while (false);
f1523($l0, $l1);
break 2;
} while (false);
f1541($l2, $l0);
$t6 = $l2 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 12; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = f1582($l4, $l3, ($l2 + 12) & 0xFFFFFFFF, 1);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
f1523($l0, 1);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

