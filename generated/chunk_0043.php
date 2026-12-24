<?php
namespace AstroValidation;
function f1464($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l7 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l7;
do {
do {
do {
do {
do {
$t0 = ($l4 < 16);
if ($t0) { break 1; }
$l8 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l9 = 1;
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l10 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 1);
if ($t3) { break 2; }
$t4 = ($l6 === 0);
if ($t4) { break 4; }
$t5 = $l1 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$l11 = unpack('V', $__hbM, $t5)[1];
$l12 = (($l11 > $l6)) ? $l11 : $l6;
$l13 = ($l11 + 4294967295) & 0xFFFFFFFF;
$t6 = $l1 + 8; if ($t6 + 8 > $__hbN) __oob($t6);
$l18 = unpack('P', $__hbM, $t6)[1];
$l9 = 0;
$l1 = 0;
do {
while (true) {
do {
$l14 = $l1;
$l1 = ($l14 + $l6) & 0xFFFFFFFF;
$t7 = ($l1 <= $l4);
if ($t7) { break 1; }
break 8;
} while (false);
$l15 = ($l14 + $l8) & 0xFFFFFFFF;
$t8 = ($l15 >= $l4);
if ($t8) { break 2; }
$t9 = (($l3 + $l15) & 0xFFFFFFFF); if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = (((__shru64($l18, (ord($__hbM[$t9])))) & 1) === 0);
if ($t10) { continue 1; }
$l16 = ($l3 + $l14) & 0xFFFFFFFF;
$l15 = $l14 ^ 4294967295;
$l1 = $l11;
do {
while (true) {
do {
$t11 = ($l12 !== $l1);
if ($t11) { break 1; }
$l1 = $l13;
do {
do {
while (true) {
$t12 = ($l1 === 4294967295);
if ($t12) { break 11; }
$t13 = ($l13 >= $l6);
if ($t13) { break 3; }
$l15 = ($l14 + $l1) & 0xFFFFFFFF;
$t14 = ($l15 >= $l4);
if ($t14) { break 2; }
$l15 = ($l16 + $l1) & 0xFFFFFFFF;
$l17 = ($l5 + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t15 = $l17; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = $l15; if ($t16 + 1 > $__hbN) __oob($t16);
$t17 = ((ord($__hbM[$t15])) === (ord($__hbM[$t16])));
if ($t17) { continue 1; }
break;
}
$l1 = ($l14 + $l10) & 0xFFFFFFFF;
continue 6;
} while (false);
f2967($l15, $l4, 1093620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l1, $l6, 1093604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = ((($l14 + $l1) & 0xFFFFFFFF) >= $l4);
if ($t18) { break 2; }
do {
$t19 = (($l5 + $l1) & 0xFFFFFFFF); if ($t19 + 1 > $__hbN) __oob($t19);
$t20 = (($l16 + $l1) & 0xFFFFFFFF); if ($t20 + 1 > $__hbN) __oob($t20);
$t21 = ((ord($__hbM[$t19])) !== (ord($__hbM[$t20])));
if ($t21) { break 1; }
$l15 = ($l15 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = (0 - $l15) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l1 = ($l14 + $l11) & 0xFFFFFFFF;
f2967((($l4 > $l1)) ? $l4 : $l1, $l4, 1093588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l15, $l4, 1093572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1456(($l7 + 8) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$t22 = $l7 + 12; if ($t22 + 4 > $__hbN) __oob($t22);
$l14 = unpack('V', $__hbM, $t22)[1];
$t23 = $l7 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$l9 = unpack('V', $__hbM, $t23)[1];
break 4;
} while (false);
$t24 = ($l6 === 0);
if ($t24) { break 2; }
$l13 = ($l6 - $l10) & 0xFFFFFFFF;
$t25 = $l1 + 16; if ($t25 + 4 > $__hbN) __oob($t25);
$l17 = unpack('V', $__hbM, $t25)[1];
$l11 = (1 - $l17) & 0xFFFFFFFF;
$t26 = $l1 + 8; if ($t26 + 8 > $__hbN) __oob($t26);
$l18 = unpack('P', $__hbM, $t26)[1];
$l9 = 0;
$l15 = 0;
$l1 = 0;
do {
do {
do {
while (true) {
$l16 = $l15;
$l14 = $l1;
$l1 = ($l14 + $l6) & 0xFFFFFFFF;
$t27 = ($l1 > $l4);
if ($t27) { break 7; }
do {
$l12 = ($l14 + $l8) & 0xFFFFFFFF;
$t28 = ($l12 >= $l4);
if ($t28) { break 1; }
$l15 = 0;
$t29 = (($l3 + $l12) & 0xFFFFFFFF); if ($t29 + 1 > $__hbN) __oob($t29);
$t30 = (((__shru64($l18, (ord($__hbM[$t29])))) & 1) === 0);
if ($t30) { continue 2; }
$l15 = ($l3 + $l14) & 0xFFFFFFFF;
$l12 = (($l17 > $l16)) ? $l17 : $l16;
$l1 = $l12;
do {
do {
do {
while (true) {
do {
$t31 = ($l1 < $l6);
if ($t31) { break 1; }
$l1 = $l17;
break 3;
} while (false);
$t32 = ((($l14 + $l1) & 0xFFFFFFFF) >= $l4);
if ($t32) { break 7; }
$t33 = (($l5 + $l1) & 0xFFFFFFFF); if ($t33 + 1 > $__hbN) __oob($t33);
$t34 = (($l15 + $l1) & 0xFFFFFFFF); if ($t34 + 1 > $__hbN) __oob($t34);
$t35 = ((ord($__hbM[$t33])) !== (ord($__hbM[$t34])));
if ($t35) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
while (true) {
$t36 = ($l1 <= $l16);
if ($t36) { break 3; }
$t37 = ($l1 >= $l6);
if ($t37) { break 9; }
$l12 = ($l14 + $l1) & 0xFFFFFFFF;
$t38 = ($l12 >= $l4);
if ($t38) { break 2; }
do {
$t39 = (($l5 + $l1) & 0xFFFFFFFF); if ($t39 + 1 > $__hbN) __oob($t39);
$t40 = (($l15 + $l1) & 0xFFFFFFFF); if ($t40 + 1 > $__hbN) __oob($t40);
$t41 = ((ord($__hbM[$t39])) !== (ord($__hbM[$t40])));
if ($t41) { break 1; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l15 = $l13;
$l1 = $l10;
break 4;
} while (false);
f2967($l12, $l4, 1093700);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t42 = ($l16 >= $l6);
if ($t42) { break 7; }
do {
$l12 = ($l14 + $l16) & 0xFFFFFFFF;
$t43 = ($l12 >= $l4);
if ($t43) { break 1; }
$l15 = $l13;
$l1 = $l10;
$t44 = (($l5 + $l16) & 0xFFFFFFFF); if ($t44 + 1 > $__hbN) __oob($t44);
$t45 = (($l3 + $l12) & 0xFFFFFFFF); if ($t45 + 1 > $__hbN) __oob($t45);
$t46 = ((ord($__hbM[$t44])) === (ord($__hbM[$t45])));
if ($t46) { break 9; }
break 3;
} while (false);
f2967($l12, $l4, 1093732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l11 + $l1) & 0xFFFFFFFF;
$l15 = 0;
} while (false);
$l1 = ($l1 + $l14) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f2967($l12, $l4, 1093652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l14 + $l12) & 0xFFFFFFFF;
f2967((($l4 > $l1)) ? $l4 : $l1, $l4, 1093668);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l1, $l6, 1093684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l16, $l6, 1093716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 1;
break 2;
} while (false);
$l14 = 0;
} while (false);
$t47 = $l0; $t48 = $l9; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0 + 4; $t50 = $l14; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$__hbG0 = ($l7 + 16) & 0xFFFFFFFF;
}

function f1465($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
$l7 = 0;
$l7 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l7;
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
f1463(($l7 + 8) & 0xFFFFFFFF, ord($__hbM[$t0]), $l3, $l4);
$t1 = $l7 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = $l7 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$__hbG0 = ($l7 + 16) & 0xFFFFFFFF;
}

function f1466($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1 + 6; if ($t0 + 1 > $__hbN) __oob($t0);
$l5 = ord($__hbM[$t0]);
$t1 = $l1 + 5; if ($t1 + 1 > $__hbN) __oob($t1);
$l6 = ord($__hbM[$t1]);
$t2 = $l1 + 4; if ($t2 + 1 > $__hbN) __oob($t2);
$l7 = ord($__hbM[$t2]);
$l8 = 0;
$t3 = $l1 + 7; if ($t3 + 1 > $__hbN) __oob($t3);
$l9 = (ord($__hbM[$t3])) & 255;
$l1 = 0;
do {
while (true) {
f678(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, 1093540);
$t4 = $l4 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l4 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
f1463($l4, $l5, unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1]);
do {
$t6 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = (unpack('V', $__hbM, $t6)[1]) & 1;
if ($t7) { break 1; }
break 3;
} while (false);
$t8 = $l4 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l10 = ((unpack('V', $__hbM, $t8)[1]) + $l1) & 0xFFFFFFFF;
$l11 = ($l10 - $l7) & 0xFFFFFFFF;
$l1 = ($l10 + 1) & 0xFFFFFFFF;
$t9 = ($l10 < $l7);
if ($t9) { continue 1; }
$l10 = ($l11 + $l6) & 0xFFFFFFFF;
$t10 = ($l10 < $l11);
if ($t10) { continue 1; }
$t11 = ($l10 >= $l3);
if ($t11) { continue 1; }
$t12 = (($l2 + $l10) & 0xFFFFFFFF); if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) !== $l9);
if ($t13) { continue 1; }
break;
}
$l8 = 1;
} while (false);
$t14 = $l0 + 4; $t15 = $l11; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l8; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1467($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l7 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l7;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l4 < 16);
if ($t0) { break 1; }
$l8 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l9 = ($l1 + 24) & 0xFFFFFFFF;
$l10 = 1;
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l11 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 1);
if ($t3) { break 2; }
$t4 = $l7 + 44; $t5 = $l9; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l7 + 40; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = $l6;
if ($t8) { break 1; }
$l10 = 1;
break 4;
} while (false);
$t9 = $l1 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l12 = unpack('V', $__hbM, $t9)[1];
$l13 = (($l12 > $l6)) ? $l12 : $l6;
$l14 = ($l12 + 4294967295) & 0xFFFFFFFF;
$t10 = $l1 + 8; if ($t10 + 8 > $__hbN) __oob($t10);
$l17 = unpack('P', $__hbM, $t10)[1];
$l10 = 0;
$l2 = 0;
while (true) {
$t11 = ((($l2 + $l6) & 0xFFFFFFFF) > $l4);
if ($t11) { break 8; }
do {
$t12 = f1461(($l7 + 40) & 0xFFFFFFFF);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
f678(($l7 + 16) & 0xFFFFFFFF, $l2, $l3, $l4, 1093556);
$t14 = $l7 + 16; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l7 + 20; if ($t15 + 4 > $__hbN) __oob($t15);
f1462(($l7 + 8) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF, unpack('V', $__hbM, $t14)[1], unpack('V', $__hbM, $t15)[1]);
$t16 = $l7 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = (((unpack('V', $__hbM, $t16)[1]) & 1) === 0);
if ($t17) { break 9; }
$t18 = $l7 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = ((unpack('V', $__hbM, $t18)[1]) + $l2) & 0xFFFFFFFF;
$t19 = ((($l2 + $l6) & 0xFFFFFFFF) > $l4);
if ($t19) { break 9; }
} while (false);
$l1 = ($l2 + $l8) & 0xFFFFFFFF;
$t20 = ($l1 >= $l4);
if ($t20) { break 6; }
$l9 = $l6;
do {
$t21 = (($l3 + $l1) & 0xFFFFFFFF); if ($t21 + 1 > $__hbN) __oob($t21);
$t22 = (((__shru64($l17, (ord($__hbM[$t21])))) & 1) === 0);
if ($t22) { break 1; }
$l15 = ($l3 + $l2) & 0xFFFFFFFF;
$l9 = $l2 ^ 4294967295;
$l1 = $l12;
do {
while (true) {
do {
$t23 = ($l13 !== $l1);
if ($t23) { break 1; }
$l1 = $l14;
do {
do {
while (true) {
$t24 = ($l1 === 4294967295);
if ($t24) { break 14; }
$t25 = ($l14 >= $l6);
if ($t25) { break 3; }
$l9 = ($l2 + $l1) & 0xFFFFFFFF;
$t26 = ($l9 >= $l4);
if ($t26) { break 2; }
$l9 = ($l15 + $l1) & 0xFFFFFFFF;
$l16 = ($l5 + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t27 = $l16; if ($t27 + 1 > $__hbN) __oob($t27);
$t28 = $l9; if ($t28 + 1 > $__hbN) __oob($t28);
$t29 = ((ord($__hbM[$t27])) === (ord($__hbM[$t28])));
if ($t29) { continue 1; }
break;
}
$l9 = $l11;
break 6;
} while (false);
f2967($l9, $l4, 1093620);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l1, $l6, 1093604);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t30 = ((($l2 + $l1) & 0xFFFFFFFF) >= $l4);
if ($t30) { break 2; }
do {
$t31 = (($l5 + $l1) & 0xFFFFFFFF); if ($t31 + 1 > $__hbN) __oob($t31);
$t32 = (($l15 + $l1) & 0xFFFFFFFF); if ($t32 + 1 > $__hbN) __oob($t32);
$t33 = ((ord($__hbM[$t31])) !== (ord($__hbM[$t32])));
if ($t33) { break 1; }
$l9 = ($l9 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l2 = (0 - $l9) & 0xFFFFFFFF;
continue 3;
} while (false);
$l1 = ($l12 + $l2) & 0xFFFFFFFF;
f2967((($l4 > $l1)) ? $l4 : $l1, $l4, 1093588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ($l9 + $l2) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1456($l7, ($l1 + 40) & 0xFFFFFFFF, $l3, $l4, $l5, $l6);
$t34 = $l7 + 4; if ($t34 + 4 > $__hbN) __oob($t34);
$l2 = unpack('V', $__hbM, $t34)[1];
$t35 = $l7; if ($t35 + 4 > $__hbN) __oob($t35);
$l10 = unpack('V', $__hbM, $t35)[1];
break 7;
} while (false);
$t36 = $l7 + 44; $t37 = $l9; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l7 + 40; $t39 = $l2; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l6;
if ($t40) { break 2; }
} while (false);
$l2 = 0;
break 5;
} while (false);
$l14 = ($l6 - $l11) & 0xFFFFFFFF;
$t41 = $l1 + 16; if ($t41 + 4 > $__hbN) __oob($t41);
$l16 = unpack('V', $__hbM, $t41)[1];
$l12 = (1 - $l16) & 0xFFFFFFFF;
$t42 = $l1 + 8; if ($t42 + 8 > $__hbN) __oob($t42);
$l17 = unpack('P', $__hbM, $t42)[1];
$l10 = 0;
$l2 = 0;
do {
do {
do {
while (true) {
$t43 = ((($l2 + $l6) & 0xFFFFFFFF) > $l4);
if ($t43) { break 4; }
do {
do {
$t44 = f1461(($l7 + 40) & 0xFFFFFFFF);
$t45 = $t44;
if ($t45) { break 1; }
$l13 = (($l16 > $l10)) ? $l16 : $l10;
break 2;
} while (false);
f678(($l7 + 32) & 0xFFFFFFFF, $l2, $l3, $l4, 1093636);
$t46 = $l7 + 32; if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = $l7 + 36; if ($t47 + 4 > $__hbN) __oob($t47);
f1462(($l7 + 24) & 0xFFFFFFFF, ($l7 + 40) & 0xFFFFFFFF, unpack('V', $__hbM, $t46)[1], unpack('V', $__hbM, $t47)[1]);
$t48 = $l7 + 24; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = (((unpack('V', $__hbM, $t48)[1]) & 1) === 0);
if ($t49) { break 5; }
$l10 = 0;
$l13 = $l16;
$t50 = $l7 + 28; if ($t50 + 4 > $__hbN) __oob($t50);
$l2 = ((unpack('V', $__hbM, $t50)[1]) + $l2) & 0xFFFFFFFF;
$t51 = ((($l2 + $l6) & 0xFFFFFFFF) > $l4);
if ($t51) { break 9; }
} while (false);
do {
$l1 = ($l2 + $l8) & 0xFFFFFFFF;
$t52 = ($l1 < $l4);
if ($t52) { break 1; }
f2967($l1, $l4, 1093652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t53 = (($l3 + $l1) & 0xFFFFFFFF); if ($t53 + 1 > $__hbN) __oob($t53);
$t54 = (((__shru64($l17, (ord($__hbM[$t53])))) & 1) === 0);
if ($t54) { break 1; }
$l15 = (($l13 > $l6)) ? $l13 : $l6;
$l9 = ($l3 + $l2) & 0xFFFFFFFF;
$l1 = $l13;
do {
do {
do {
while (true) {
do {
$t55 = ($l15 !== $l1);
if ($t55) { break 1; }
$l1 = $l16;
break 3;
} while (false);
$t56 = ((($l2 + $l1) & 0xFFFFFFFF) >= $l4);
if ($t56) { break 6; }
$t57 = (($l5 + $l1) & 0xFFFFFFFF); if ($t57 + 1 > $__hbN) __oob($t57);
$t58 = (($l9 + $l1) & 0xFFFFFFFF); if ($t58 + 1 > $__hbN) __oob($t58);
$t59 = ((ord($__hbM[$t57])) !== (ord($__hbM[$t58])));
if ($t59) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
while (true) {
$t60 = ($l1 <= $l10);
if ($t60) { break 3; }
$t61 = ($l1 >= $l6);
if ($t61) { break 9; }
$l15 = ($l2 + $l1) & 0xFFFFFFFF;
$t62 = ($l15 >= $l4);
if ($t62) { break 2; }
do {
$t63 = (($l5 + $l1) & 0xFFFFFFFF); if ($t63 + 1 > $__hbN) __oob($t63);
$t64 = (($l9 + $l1) & 0xFFFFFFFF); if ($t64 + 1 > $__hbN) __oob($t64);
$t65 = ((ord($__hbM[$t63])) !== (ord($__hbM[$t64])));
if ($t65) { break 1; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l10 = $l14;
$l1 = $l11;
break 4;
} while (false);
f2967($l15, $l4, 1093700);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = ($l10 >= $l6);
if ($t66) { break 7; }
do {
$l9 = ($l2 + $l10) & 0xFFFFFFFF;
$t67 = ($l9 >= $l4);
if ($t67) { break 1; }
$l15 = ($l5 + $l10) & 0xFFFFFFFF;
$l10 = $l14;
$l1 = $l11;
$t68 = $l15; if ($t68 + 1 > $__hbN) __oob($t68);
$t69 = (($l3 + $l9) & 0xFFFFFFFF); if ($t69 + 1 > $__hbN) __oob($t69);
$t70 = ((ord($__hbM[$t68])) === (ord($__hbM[$t69])));
if ($t70) { break 11; }
break 3;
} while (false);
f2967($l9, $l4, 1093732);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l12 + $l1) & 0xFFFFFFFF;
$l10 = 0;
} while (false);
$l2 = ($l1 + $l2) & 0xFFFFFFFF;
continue 3;
} while (false);
$l2 = ($l2 + $l6) & 0xFFFFFFFF;
$l10 = 0;
continue 2;
} while (false);
break;
}
$l1 = ($l13 + $l2) & 0xFFFFFFFF;
f2967((($l4 > $l1)) ? $l4 : $l1, $l4, 1093668);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l1, $l6, 1093684);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l10, $l6, 1093716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 0;
break 4;
} while (false);
f2967($l1, $l4, 1093572);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = 1;
break 2;
} while (false);
} while (false);
$t71 = $l0; $t72 = $l10; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0 + 4; $t74 = $l2; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$__hbG0 = ($l7 + 48) & 0xFFFFFFFF;
}

function f1468($l0, $l1) {
return ($l0 - $l1) & 0xFFFFFFFF;
}

function f1469($l0, $l1) {
global $__hbM, $__hbN;
$t0 = ($l1 & 255) + 1093812; if ($t0 + 1 > $__hbN) __oob($t0);
return ord($__hbM[$t0]);
}

function f1470($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = ($l2 + 4294967291) & 0xFFFFFFFF;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 5; } else { break 1; }
} while (false);
$t2 = ($l2 === 64);
if ($t2) { break 2; }
} while (false);
$t3 = $l0; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
return;
} while (false);
$t5 = $l1 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l1 + 8; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
return;
} while (false);
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = $l1; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l1 + 8; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
return;
} while (false);
$t19 = $l1 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$l1 = unpack('V', $__hbM, $t19)[1];
$t20 = $l1; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l1 + 8; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
}

function f1471($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f122(($l2 + 8) & 0xFFFFFFFF, $l1, 4, 4);
$t0 = $l2 + 8; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
$t1 = $l0 + 8; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l3; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1472($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f1538($l0);
} while (false);
$t3 = $l0 + 8; $t4 = ($l2 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = (((unpack('V', $__hbM, $t5)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f1473($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f547($l0);
} while (false);
}

function f1474($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f1475($l3, $l2, ($l3 + 12) & 0xFFFFFFFF);
$t2 = $l3; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l3 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f2932($l0, $l1, unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
$l2 = $t4;
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l2;
}

function f1475($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = ($l1 < 128);
if ($t0) { break 1; }
$l3 = ($l1 & 63) | 4294967168;
$l4 = $l1 >> (6 & 31);
do {
$t1 = ($l1 >= 2048);
if ($t1) { break 1; }
$t2 = $l2 + 1; $t3 = $l3; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$t4 = $l2; $t5 = $l4 | 192; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$l1 = 2;
break 3;
} while (false);
$l5 = $l1 >> (12 & 31);
$l4 = ($l4 & 63) | 4294967168;
do {
$t6 = ($l1 > 65535);
if ($t6) { break 1; }
$t7 = $l2 + 2; $t8 = $l3; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$t9 = $l2 + 1; $t10 = $l4; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l2; $t12 = $l5 | 224; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$l1 = 3;
break 3;
} while (false);
$t13 = $l2 + 3; $t14 = $l3; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l2 + 2; $t16 = $l4; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l2 + 1; $t18 = ($l5 & 63) | 4294967168; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l2; $t20 = ($l1 >> (18 & 31)) | 4294967280; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$l1 = 4;
break 2;
} while (false);
$t21 = $l2; $t22 = $l1; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$l1 = 1;
} while (false);
$t23 = $l0 + 4; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0; $t26 = $l2; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
}

function f1476($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f1475($l4, $l3, ($l4 + 12) & 0xFFFFFFFF);
$t2 = $l4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l4 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = f2932($l1, $l2, unpack('V', $__hbM, $t2)[1], $l3);
$l5 = $t4;
$t5 = $l0 + 4; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = ($l5) ? (($l1 + $l3) & 0xFFFFFFFF) : 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1477($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
f1478(($l3 + 8) & 0xFFFFFFFF, $l2, $l4, 1094068);
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 8; $t4 = $l5; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 12; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 16; $t10 = ($l4 - $l2) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = unpack('V', $__hbM, $t11)[1];
$t12 = $l0 + 4; $t13 = ($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = ($l1 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1478($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
$t0 = ($l1 <= $l2);
if ($t0) { break 1; }
$t1 = $l4 + 8; $t2 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 4; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f2981(($l4 + 4) & 0xFFFFFFFF, $l2, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l0 + 4; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f1479($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f1500($l0, $l2, $l1, 4, 4);
} while (false);
}

function f1480($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1481(($l2 + 4) & 0xFFFFFFFF, $l1);
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
f1479($l0, unpack('V', $__hbM, $t2)[1]);
$t3 = $l0 + 4; if ($t3 + 8 > $__hbN) __oob($t3);
$l3 = unpack('P', $__hbM, $t3)[1];
$t4 = $l2 + 4; $t5 = ($l0 + 8) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 8; $t7 = __rotl64($l3, 32); if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
f1482($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2957(1094084, 35, 1094104);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1481($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l1 === 0);
if ($t3) { break 2; }
$l3 = __divu($l2, $l1);
$l1 = ($l3 + ((int)(((($l2 - (__mul32($l3, $l1))) & 0xFFFFFFFF) !== 0)))) & 0xFFFFFFFF;
} while (false);
$t4 = $l0 + 8; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 4; $t7 = 1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
return;
} while (false);
f2995(1099940);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1482($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l2 + 24; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l2 + 16; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l1 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l1 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$l4 = ((unpack('V', $__hbM, $t6)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
$t9 = $l0 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
do {
while (true) {
f1502(($l2 + 8) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t10 = $l2 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l0 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l0 === 0);
if ($t11) { break 2; }
$t12 = $l2 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = f1503($l0, ($l0 + (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF, 0, $l1);
$t14 = $l4; $t15 = $t13; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l5; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1483($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
f122(($l3 + 8) & 0xFFFFFFFF, $l2, 4, 4);
$t1 = $l3 + 28; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3 + 8; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l3 + 20; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
f1484(($l3 + 20) & 0xFFFFFFFF, $l2, $l1);
$t6 = $l3 + 28; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 20; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
break 2;
} while (false);
f1485(($l3 + 20) & 0xFFFFFFFF, $l2, 1, 4, 4);
$t12 = $l3 + 24; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = $l3 + 20; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ((unpack('V', $__hbM, $t13)[1]) === 1);
if ($t14) { break 2; }
$t15 = $l3 + 28; if ($t15 + 4 > $__hbN) __oob($t15);
$l4 = unpack('V', $__hbM, $t15)[1];
$t16 = $l0 + 8; $t17 = $l2; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 4; $t19 = $l4; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
$t22 = $l3 + 28; if ($t22 + 4 > $__hbN) __oob($t22);
f2937($l1, unpack('V', $__hbM, $t22)[1]);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1484($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
f1479($l0, $l1);
$l3 = (($l1 > 1)) ? $l1 : 1;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$l6 = ((unpack('V', $__hbM, $t0)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
while (true) {
do {
$t2 = $l4;
if ($t2) { break 1; }
$l4 = ($l5 + $l3) & 0xFFFFFFFF;
$t3 = $l1;
if ($t3) { break 3; }
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 4;
} while (false);
$t4 = $l6; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l6 = ($l6 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l6; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l0 + 8; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
}

function f1485($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
do {
$l6 = __mul64($l4, $l1);
$t0 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l4 = ($l6 & 0xFFFFFFFF);
$t1 = ($l4 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l4;
if ($t2) { break 2; }
$t3 = $l0 + 8; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l3 = 0;
$t5 = $l0 + 4; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 4;
} while (false);
$t7 = $l0 + 4; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
f198(($l5 + 8) & 0xFFFFFFFF, $l3, $l4, $l2);
do {
$t9 = $l5 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 8; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l3 = 0;
break 3;
} while (false);
$t15 = $l0 + 8; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$l3 = 1;
} while (false);
$t19 = $l0; $t20 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f1486($l0) {
f1487($l0);
f1324($l0);
}

function f1487($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
f1473($l0);
$l0 = ($l0 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f1488($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
f1473($l0);
} while (false);
}

function f1489($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l6;
$t0 = $l6 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f2952($l0, ($l6 + 8) & 0xFFFFFFFF, 1094132, ($l6 + 12) & 0xFFFFFFFF, 1094132, $l3, $l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1490($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
do {
do {
$t0 = $l0 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1) { break 1; }
f1491($l2, $l0);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { break 2; }
$l3 = 0;
$t4 = (__s32($l1) <= __s32(0));
if ($t4) { break 1; }
$t5 = $l2 + 8; if ($t5 + 8 > $__hbN) __oob($t5);
$l3 = (int)(__ltu64((unpack('P', $__hbM, $t5)[1]), $l1));
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
$s0 = $l3;
return $s0;
} while (false);
f2989(1094148, 28, 1094176);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1491($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1541(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = ((unpack('V', $__hbM, $t0)[1]) << (2 & 31)) & 0xFFFFFFFF;
$l4 = 0;
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l5 = 0;
do {
while (true) {
$t2 = ($l1 === 0);
if ($t2) { break 2; }
do {
$t3 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = unpack('V', $__hbM, $t3)[1];
if ($t4) { break 1; }
$l5 = __add64($l5, -32);
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t5 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 8; $t7 = __sub64(((__ctz32((unpack('V', $__hbM, $t5)[1])))), $l5); if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$l4 = 1;
} while (false);
$t8 = $l0; $t9 = $l4; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1492($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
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
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = $l4 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 1);
if ($t7) { break 2; }
} while (false);
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l3 + 8; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l3; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
f1493($l0, $l3, $l2 >> (5 & 31), $l2 & 31);
break 2;
} while (false);
f1494($l0, $l1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1493($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = $l2;
if ($t0) { break 1; }
f1494(($l4 + 24) & 0xFFFFFFFF, $l1);
$t1 = $l3 & 255;
if ($t1) { break 2; }
$t2 = $l4 + 32; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 24; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
break 6;
} while (false);
do {
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = (((unpack('V', $__hbM, $t9)[1]) === 4294967294)) ? (unpack('V', $__hbM, $t8)[1]) : $l1;
$t10 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = ((unpack('V', $__hbM, $t10)[1]) === 4294967295);
if ($t11) { break 1; }
$t12 = $l5 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l6 = unpack('V', $__hbM, $t12)[1];
break 2;
} while (false);
$t13 = $l5 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l6 = unpack('V', $__hbM, $t13)[1];
} while (false);
$l6 = ((($l6 + $l2) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
f1471(($l4 + 36) & 0xFFFFFFFF, (($l6 < $l2)) ? 4294967295 : $l6);
f1525(($l4 + 36) & 0xFFFFFFFF, $l2, 0);
f1541(($l4 + 16) & 0xFFFFFFFF, $l5);
$t14 = $l4 + 16; if ($t14 + 4 > $__hbN) __oob($t14);
$l5 = unpack('V', $__hbM, $t14)[1];
$t15 = $l4 + 20; if ($t15 + 4 > $__hbN) __oob($t15);
f1505(($l4 + 36) & 0xFFFFFFFF, $l5, ($l5 + (((unpack('V', $__hbM, $t15)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$t16 = $l4 + 44; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l4 + 32; $t18 = unpack('V', $__hbM, $t16)[1]; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4 + 36; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l4 + 24; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = (($l3 & 255) === 0);
if ($t22) { break 2; }
} while (false);
$l5 = 0;
$l7 = (0 - $l3) & 0xFFFFFFFF;
do {
do {
$t23 = $l4 + 24; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = ((unpack('V', $__hbM, $t23)[1]) === 4294967295);
if ($t24) { break 1; }
$t25 = $l4 + 32; if ($t25 + 4 > $__hbN) __oob($t25);
$l5 = unpack('V', $__hbM, $t25)[1];
$t26 = $l4 + 28; if ($t26 + 4 > $__hbN) __oob($t26);
$l6 = unpack('V', $__hbM, $t26)[1];
break 2;
} while (false);
$l6 = 4;
$t27 = $l4 + 28; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = ((unpack('V', $__hbM, $t27)[1]) !== 1);
if ($t28) { break 1; }
$l6 = ($l4 + 32) & 0xFFFFFFFF;
$l5 = 1;
} while (false);
f1557(($l4 + 8) & 0xFFFFFFFF, $l2, $l6, $l5, 1095108);
$l8 = $l3 & 31;
$l9 = $l7 & 31;
$t29 = $l4 + 12; if ($t29 + 4 > $__hbN) __oob($t29);
$l5 = ((unpack('V', $__hbM, $t29)[1]) << (2 & 31)) & 0xFFFFFFFF;
$l6 = 0;
$t30 = $l4 + 8; if ($t30 + 4 > $__hbN) __oob($t30);
$l3 = unpack('V', $__hbM, $t30)[1];
while (true) {
$t31 = ($l5 === 0);
if ($t31) { break 3; }
$t32 = $l3; if ($t32 + 4 > $__hbN) __oob($t32);
$l7 = unpack('V', $__hbM, $t32)[1];
$t33 = $l3; $t34 = (($l7 << ($l8 & 31)) & 0xFFFFFFFF) | $l6; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$l5 = ($l5 + 4294967292) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l6 = $l7 >> ($l9 & 31);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t35 = $l4 + 44; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l0 + 8; $t37 = unpack('V', $__hbM, $t35)[1]; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 36; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l0; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
break 2;
} while (false);
do {
$t41 = ($l6 === 0);
if ($t41) { break 1; }
f1523(($l4 + 24) & 0xFFFFFFFF, $l6);
} while (false);
$t42 = $l4 + 32; if ($t42 + 4 > $__hbN) __oob($t42);
$t43 = $l0 + 8; $t44 = unpack('V', $__hbM, $t42)[1]; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l4 + 24; if ($t45 + 8 > $__hbN) __oob($t45);
$t46 = $l0; $t47 = unpack('P', $__hbM, $t45)[1]; if ($t46 + 8 > $__hbN) __oob($t46);
__st64($__hbM, $t46, $t47);
$t48 = ($l2 === 0);
if ($t48) { break 2; }
} while (false);
f1488($l1);
} while (false);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1494($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
return;
} while (false);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
f1515($l0, unpack('V', $__hbM, $t8)[1]);
}

function f1495($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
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
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = $l4 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 1);
if ($t7) { break 2; }
} while (false);
$t8 = f1496($l2, 32, 1094192);
$l4 = $t8;
$t9 = f1497($l2, 32, 1094224);
$l2 = $t9;
$t10 = $l1 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l3 + 8; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l3; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
f1493($l0, $l3, $l4, $l2);
break 2;
} while (false);
f1494($l0, $l1);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1496($l0, $l1, $l2) {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$s0 = __divu($l0, $l1);
return $s0;
} while (false);
f2995($l2);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1497($l0, $l1, $l2) {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$s0 = __remu($l0, $l1);
return $s0;
} while (false);
f2996($l2);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1498($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
do {
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = (((unpack('V', $__hbM, $t1)[1]) === 4294967294)) ? (unpack('V', $__hbM, $t0)[1]) : $l1;
$t2 = $l3; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l3 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = $l3 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 1);
if ($t7) { break 2; }
} while (false);
f1499($l0, $l1, (__ltu64($l2, 137438953472)) ? (((__shru64($l2, 5)) & 0xFFFFFFFF)) : 4294967295, (($l2 & 0xFFFFFFFF)) & 31);
return;
} while (false);
f1494($l0, $l1);
}

function f1499($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$l7 = (($l6 === 4294967294)) ? $l5 : $l1;
$t2 = $l7; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l7 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l7 = unpack('V', $__hbM, $t4)[1];
break 2;
} while (false);
$t5 = $l7 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
} while (false);
do {
do {
do {
do {
$t6 = ($l2 >= $l7);
if ($t6) { break 1; }
do {
do {
$t7 = ($l6 === 4294967294);
if ($t7) { break 1; }
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l4 + 40; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1; if ($t11 + 8 > $__hbN) __oob($t11);
$l8 = unpack('P', $__hbM, $t11)[1];
$t12 = $l4 + 32; $t13 = $l8; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
do {
do {
$t14 = ((($l8 & 0xFFFFFFFF)) === 4294967295);
if ($t14) { break 1; }
f1477(($l4 + 60) & 0xFFFFFFFF, ($l4 + 32) & 0xFFFFFFFF, $l2);
f1585(($l4 + 60) & 0xFFFFFFFF);
break 2;
} while (false);
$t15 = ($l2 >= 2);
if ($t15) { break 5; }
$t16 = ($l2 !== 1);
if ($t16) { break 1; }
$t17 = $l4 + 36; $t18 = 0; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
f1526(($l4 + 32) & 0xFFFFFFFF);
$t19 = $l4 + 40; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l4 + 56; $t21 = unpack('V', $__hbM, $t19)[1]; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l4 + 32; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l4 + 48; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
break 2;
} while (false);
f1541(($l4 + 24) & 0xFFFFFFFF, $l5);
$t25 = $l4 + 24; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l4 + 28; if ($t26 + 4 > $__hbN) __oob($t26);
f1557(($l4 + 16) & 0xFFFFFFFF, $l2, unpack('V', $__hbM, $t25)[1], unpack('V', $__hbM, $t26)[1], 1095124);
$t27 = $l4 + 16; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l4 + 20; if ($t28 + 4 > $__hbN) __oob($t28);
f1517(($l4 + 48) & 0xFFFFFFFF, unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1]);
} while (false);
$t29 = (($l3 & 255) === 0);
if ($t29) { break 3; }
$l1 = 0;
$l6 = (0 - $l3) & 0xFFFFFFFF;
do {
do {
$t30 = $l4 + 48; if ($t30 + 4 > $__hbN) __oob($t30);
$t31 = ((unpack('V', $__hbM, $t30)[1]) === 4294967295);
if ($t31) { break 1; }
$t32 = $l4 + 56; if ($t32 + 4 > $__hbN) __oob($t32);
$l1 = unpack('V', $__hbM, $t32)[1];
$t33 = $l4 + 52; if ($t33 + 4 > $__hbN) __oob($t33);
$l2 = unpack('V', $__hbM, $t33)[1];
break 2;
} while (false);
$l2 = 4;
$t34 = $l4 + 52; if ($t34 + 4 > $__hbN) __oob($t34);
$t35 = ((unpack('V', $__hbM, $t34)[1]) !== 1);
if ($t35) { break 1; }
$l2 = ($l4 + 56) & 0xFFFFFFFF;
$l1 = 1;
} while (false);
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l3 = $l3 & 31;
$l5 = $l6 & 31;
$l2 = 0;
do {
while (true) {
$t36 = ($l1 === 0);
if ($t36) { break 2; }
$l6 = ($l7 + $l1) & 0xFFFFFFFF;
$t37 = $l6; if ($t37 + 4 > $__hbN) __oob($t37);
$t38 = $l6;
$l6 = unpack('V', $__hbM, $t37)[1];
$t39 = $t38; $t40 = ($l6 >> ($l3 & 31)) | $l2; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$l1 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l2 = ($l6 << ($l5 & 31)) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t41 = $l4 + 48; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = ((unpack('V', $__hbM, $t41)[1]) === 4294967295);
if ($t42) { break 1; }
$t43 = $l4 + 56; if ($t43 + 4 > $__hbN) __oob($t43);
$l1 = unpack('V', $__hbM, $t43)[1];
$t44 = ($l1 === 0);
if ($t44) { break 5; }
$t45 = $l4 + 52; if ($t45 + 4 > $__hbN) __oob($t45);
$t46 = (((((unpack('V', $__hbM, $t45)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t46 + 4 > $__hbN) __oob($t46);
$t47 = unpack('V', $__hbM, $t46)[1];
if ($t47) { break 5; }
break 2;
} while (false);
$t48 = $l4 + 52; if ($t48 + 4 > $__hbN) __oob($t48);
$t49 = ((unpack('V', $__hbM, $t48)[1]) !== 1);
if ($t49) { break 4; }
$t50 = $l4 + 56; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = unpack('V', $__hbM, $t50)[1];
if ($t51) { break 4; }
} while (false);
f1521(($l4 + 8) & 0xFFFFFFFF, ($l4 + 48) & 0xFFFFFFFF);
break 3;
} while (false);
do {
$t52 = ($l6 === 4294967294);
if ($t52) { break 1; }
$t53 = $l0; $t54 = $l6; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1 + 8; if ($t55 + 4 > $__hbN) __oob($t55);
$l1 = (int)(($l6 === 4294967295));
$t56 = $l0 + 8; $t57 = ($l1) ? (unpack('V', $__hbM, $t55)[1]) : 0; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 4; $t59 = ($l1) ? 0 : $l5; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
break 4;
} while (false);
$t60 = 0 + 1094312; if ($t60 + 4 > $__hbN) __oob($t60);
$t61 = $l0 + 8; $t62 = unpack('V', $__hbM, $t60)[1]; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = 0 + 1094304; if ($t63 + 8 > $__hbN) __oob($t63);
$t64 = $l0; $t65 = unpack('P', $__hbM, $t63)[1]; if ($t64 + 8 > $__hbN) __oob($t64);
__st64($__hbM, $t64, $t65);
break 3;
} while (false);
f2953(1094316, 26, 1094344);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = $l4 + 56; if ($t66 + 4 > $__hbN) __oob($t66);
$t67 = $l0 + 8; $t68 = unpack('V', $__hbM, $t66)[1]; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l4 + 48; if ($t69 + 8 > $__hbN) __oob($t69);
$t70 = $l0; $t71 = unpack('P', $__hbM, $t69)[1]; if ($t70 + 8 > $__hbN) __oob($t70);
__st64($__hbM, $t70, $t71);
} while (false);
$__hbG0 = ($l4 + 80) & 0xFFFFFFFF;
}

function f1500($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f1501(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
do {
$t0 = $l5 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l5 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
f2937($l4, unpack('V', $__hbM, $t2)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f1501($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
do {
do {
$t0 = $l5;
if ($t0) { break 1; }
break 2;
} while (false);
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
$t1 = ($l2 < $l3);
if ($t1) { break 1; }
$l7 = (($l5 === 1)) ? 8 : ((($l5 < 1025)) ? 4 : 1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = ((unpack('V', $__hbM, $t2)[1]) << (1 & 31)) & 0xFFFFFFFF;
$l8 = (($l8 > $l2)) ? $l8 : $l2;
$l7 = (($l7 > $l8)) ? $l7 : $l8;
f1539(($l6 + 4) & 0xFFFFFFFF, $l1, $l7, $l4, $l5);
do {
$t3 = $l6 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l6 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l8 = unpack('V', $__hbM, $t5)[1];
$t6 = $l6 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
break 2;
} while (false);
$t7 = $l6 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1; $t9 = $l7; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 4; $t11 = $l5; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$l7 = 4294967295;
} while (false);
$t12 = $l0 + 4; $t13 = $l8; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l7; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$__hbG0 = ($l6 + 16) & 0xFFFFFFFF;
}

function f1502($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
f1532($l2, unpack('V', $__hbM, $t2)[1], $l3, (($l3 < $l4)) ? $l3 : $l4, 1099924);
$t4 = $l2 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l2 + 8; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l1; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
} while (false);
$t9 = $l0 + 4; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1503($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$t0 = $l3; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = (ord($__hbM[$t0])) & 31;
do {
while (true) {
$t1 = ($l1 === $l0);
if ($t1) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t2 = $l1; if ($t2 + 1 > $__hbN) __oob($t2);
$l2 = (($l2 << ($l3 & 31)) & 0xFFFFFFFF) | (ord($__hbM[$t2]));
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l2;
}

